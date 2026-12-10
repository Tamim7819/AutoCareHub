<?php
class VehicleController extends Controller
{
    public function index(): void
    {
        $userId = $this->requireAuth();
        $this->view('vehicles/index', [
            'title'    => 'My Vehicles',
            'vehicles' => (new Vehicle())->allForUser($userId),
        ], 'app');
    }

    public function create(): void
    {
        $this->requireAuth();
        $this->renderForm('create', ['vehicle_type' => 'Sedan', 'current_mileage' => '0'], []);
    }

    public function store(): void
    {
        $userId = $this->requireAuth();
        $this->verifyCsrf();

        [$values, $errors] = $this->readInput();
        $vehicles = new Vehicle();
        if (!isset($errors['registration_number']) && $vehicles->registrationExists($userId, $values['registration_number'])) {
            $errors['registration_number'] = 'You already have a vehicle with this registration number.';
        }
        if ($errors) {
            $this->renderForm('create', $values, $errors, 422);
            return;
        }

        try {
            $id = $vehicles->create($userId, $this->toDbValues($values));
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) === 1062) {   // duplicate, caught by the UNIQUE constraint
                $this->renderForm('create', $values, ['registration_number' => 'You already have a vehicle with this registration number.'], 422);
                return;
            }
            throw $e;
        }
        Session::flash('success', 'Vehicle added.');
        $this->redirect('/vehicles/' . $id);
    }

    public function show(int $id): void
    {
        $userId  = $this->requireAuth();
        $vehicles = new Vehicle();
        $vehicle = $this->ownedVehicle($vehicles, $id, $userId);
        $this->view('vehicles/show', [
            'title'   => $vehicle['brand'] . ' ' . $vehicle['model'],
            'vehicle' => $vehicle,
            'stats'   => $vehicles->stats($id),
            'services' => (new ServiceRecord())->listForUser($userId, $id),
            'reminders' => (new Reminder())->listForUser($userId, $id),
        ], 'app');
    }

    public function edit(int $id): void
    {
        $userId  = $this->requireAuth();
        $vehicle = $this->ownedVehicle(new Vehicle(), $id, $userId);
        $this->renderForm('edit', $vehicle, [], 200, $id);
    }

    public function update(int $id): void
    {
        $userId = $this->requireAuth();
        $this->verifyCsrf();
        $vehicles = new Vehicle();
        $this->ownedVehicle($vehicles, $id, $userId);          // 404 if it is not yours

        [$values, $errors] = $this->readInput();
        if (!isset($errors['registration_number']) && $vehicles->registrationExists($userId, $values['registration_number'], $id)) {
            $errors['registration_number'] = 'You already have another vehicle with this registration number.';
        }
        if ($errors) {
            $this->renderForm('edit', $values, $errors, 422, $id);
            return;
        }

        try {
            $vehicles->update($id, $userId, $this->toDbValues($values));
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) === 1062) {
                $this->renderForm('edit', $values, ['registration_number' => 'You already have another vehicle with this registration number.'], 422, $id);
                return;
            }
            throw $e;
        }
        Session::flash('success', 'Vehicle updated.');
        $this->redirect('/vehicles/' . $id);
    }

    public function delete(int $id): void
    {
        $userId = $this->requireAuth();
        $this->verifyCsrf();
        $vehicles = new Vehicle();
        $vehicle  = $this->ownedVehicle($vehicles, $id, $userId);
        $vehicles->delete($id, $userId);
        Session::flash('success', 'Vehicle "' . $vehicle['brand'] . ' ' . $vehicle['model'] . '" and its records were deleted.');
        $this->redirect('/vehicles');
    }

    // ------------------------------------------------------------------ helpers

    /** Authorization: a vehicle that belongs to someone else looks exactly like one that does not exist. */
    private function ownedVehicle(Vehicle $vehicles, int $id, int $userId): array
    {
        $vehicle = $vehicles->findForUser($id, $userId);
        if (!$vehicle) {
            $this->abort(404, 'Vehicle not found.');
        }
        return $vehicle;
    }

    private function renderForm(string $mode, array $values, array $errors, int $status = 200, int $id = 0): void
    {
        http_response_code($status);
        $this->view('vehicles/form', [
            'title'  => $mode === 'edit' ? 'Edit Vehicle' : 'Add Vehicle',
            'mode'   => $mode,
            'id'     => $id,
            'values' => $values,
            'errors' => $errors,
        ], 'app');
    }

    /** Read and validate the form. Returns [cleanValues, errors]. */
    private function readInput(): array
    {
        $clean = fn($v) => trim(preg_replace('/\s+/u', ' ', (string) $v));

        $values = [
            'brand'               => $clean($_POST['brand'] ?? ''),
            'model'               => $clean($_POST['model'] ?? ''),
            'manufacturing_year'  => trim((string) ($_POST['manufacturing_year'] ?? '')),
            'registration_number' => str_upper($clean($_POST['registration_number'] ?? '')),
            'vehicle_type'        => (string) ($_POST['vehicle_type'] ?? ''),
            'current_mileage'     => trim((string) ($_POST['current_mileage'] ?? '')),
        ];
        if ($values['current_mileage'] === '') {
            $values['current_mileage'] = '0';
        }

        $errors = [];
        if ($values['brand'] === '')                  { $errors['brand'] = 'Please enter the brand.'; }
        elseif (str_len($values['brand']) > 50)       { $errors['brand'] = 'Brand can be at most 50 characters.'; }

        if ($values['model'] === '')                  { $errors['model'] = 'Please enter the model.'; }
        elseif (str_len($values['model']) > 50)       { $errors['model'] = 'Model can be at most 50 characters.'; }

        $maxYear = (int) date('Y') + 1;
        if ($values['manufacturing_year'] === '' || !ctype_digit($values['manufacturing_year'])
            || (int) $values['manufacturing_year'] < 1950 || (int) $values['manufacturing_year'] > $maxYear) {
            $errors['manufacturing_year'] = "Enter a year between 1950 and $maxYear.";
        }

        $reg = $values['registration_number'];
        if ($reg === '')                                                  { $errors['registration_number'] = 'Please enter the registration number.'; }
        elseif (str_len($reg) > 30)                                       { $errors['registration_number'] = 'Registration number can be at most 30 characters.'; }
        elseif (!preg_match('/^[\p{L}\p{M}\p{N} \-\.\/]+$/u', $reg))      { $errors['registration_number'] = 'Use only letters, numbers, spaces and hyphens.'; }

        if (!in_array($values['vehicle_type'], Vehicle::TYPES, true)) {
            $errors['vehicle_type'] = 'Choose a vehicle type.';
        }

        if (!ctype_digit($values['current_mileage']) || (int) $values['current_mileage'] > 9999999) {
            $errors['current_mileage'] = 'Enter the mileage as a whole number from 0 to 9,999,999.';
        }
        return [$values, $errors];
    }

    private function toDbValues(array $v): array
    {
        $v['manufacturing_year'] = (int) $v['manufacturing_year'];
        $v['current_mileage']    = (int) $v['current_mileage'];
        return $v;
    }
}
