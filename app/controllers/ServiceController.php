<?php
class ServiceController extends Controller
{
    /** Service history of all vehicles, with an optional vehicle filter. */
    public function index(): void
    {
        $userId  = $this->requireAuth();
        $options = (new Vehicle())->options($userId);

        $filterId = (int) ($_GET['vehicle'] ?? 0);
        if (!in_array($filterId, array_map('intval', array_column($options, 'id')), true)) {
            $filterId = 0;                                    // ignore ids that are not yours
        }
        $records = (new ServiceRecord())->listForUser($userId, $filterId ?: null);

        $this->view('services/index', [
            'title'    => 'Service History',
            'vehicles' => $options,
            'filterId' => $filterId,
            'records'  => $records,
            'total'    => array_sum(array_map(fn($r) => (float) $r['cost'], $records)),
        ], 'app');
    }

    public function create(): void
    {
        $userId  = $this->requireAuth();
        $options = (new Vehicle())->options($userId);
        if (!$options) {
            Session::flash('info', 'Add a vehicle first, then you can record its services.');
            $this->redirect('/vehicles/create');
        }
        $ids = array_map('intval', array_column($options, 'id'));
        $pre = (int) ($_GET['vehicle'] ?? 0);
        $carId = in_array($pre, $ids, true) ? $pre : (count($ids) === 1 ? $ids[0] : '');

        $this->renderForm('create', [
            'car_id' => (string) $carId, 'service_type_id' => '', 'service_date' => date('Y-m-d'),
            'cost' => '', 'mileage' => '', 'description' => '', 'notes' => '',
        ], [], 200, 0, $userId);
    }

    public function store(): void
    {
        $userId = $this->requireAuth();
        $this->verifyCsrf();

        [$values, $errors] = $this->readInput($userId);
        if ($errors) {
            $this->renderForm('create', $values, $errors, 422, 0, $userId);
            return;
        }
        $data = $this->toDbValues($values);
        (new ServiceRecord())->create($data);
        $this->syncMileage($data, $userId);

        Session::flash('success', 'Service record added.');
        $this->redirect('/vehicles/' . $data['car_id']);
    }

    public function edit(int $id): void
    {
        $userId = $this->requireAuth();
        $record = $this->ownedRecord($id, $userId);
        $values = [
            'car_id' => (string) $record['car_id'], 'service_type_id' => (string) $record['service_type_id'],
            'service_date' => $record['service_date'], 'cost' => (string) $record['cost'],
            'mileage' => $record['mileage'] === null ? '' : (string) $record['mileage'],
            'description' => (string) $record['description'], 'notes' => (string) $record['notes'],
        ];
        $this->renderForm('edit', $values, [], 200, $id, $userId);
    }

    public function update(int $id): void
    {
        $userId = $this->requireAuth();
        $this->verifyCsrf();
        $this->ownedRecord($id, $userId);                     // 404 if it is not yours

        [$values, $errors] = $this->readInput($userId);
        if ($errors) {
            $this->renderForm('edit', $values, $errors, 422, $id, $userId);
            return;
        }
        $data = $this->toDbValues($values);
        (new ServiceRecord())->update($id, $userId, $data);
        $this->syncMileage($data, $userId);

        Session::flash('success', 'Service record updated.');
        $this->redirect('/vehicles/' . $data['car_id']);
    }

    public function delete(int $id): void
    {
        $userId = $this->requireAuth();
        $this->verifyCsrf();
        $record = $this->ownedRecord($id, $userId);
        (new ServiceRecord())->delete($id, $userId);

        Session::flash('success', 'Service record deleted.');
        // Go back to where the user came from (whitelisted values only)
        $this->redirect(($_POST['from'] ?? '') === 'vehicle' ? '/vehicles/' . $record['car_id'] : '/services');
    }

    // ------------------------------------------------------------------ helpers

    private function ownedRecord(int $id, int $userId): array
    {
        $record = (new ServiceRecord())->findForUser($id, $userId);
        if (!$record) {
            $this->abort(404, 'Service record not found.');
        }
        return $record;
    }

    private function renderForm(string $mode, array $values, array $errors, int $status, int $id, int $userId): void
    {
        http_response_code($status);
        $this->view('services/form', [
            'title'        => $mode === 'edit' ? 'Edit Service Record' : 'Add Service Record',
            'mode'         => $mode,
            'id'           => $id,
            'values'       => $values,
            'errors'       => $errors,
            'vehicles'     => (new Vehicle())->options($userId),
            'serviceTypes' => (new ServiceType())->all(),
            'today'        => date('Y-m-d'),
        ], 'app');
    }

    /** Read and validate the form. Returns [cleanValues, errors]. */
    private function readInput(int $userId): array
    {
        $values = [
            'car_id'          => trim((string) ($_POST['car_id'] ?? '')),
            'service_type_id' => trim((string) ($_POST['service_type_id'] ?? '')),
            'service_date'    => trim((string) ($_POST['service_date'] ?? '')),
            'cost'            => str_replace(',', '', trim((string) ($_POST['cost'] ?? ''))),   // allow "1,500"
            'mileage'         => trim((string) ($_POST['mileage'] ?? '')),
            'description'     => trim(preg_replace('/\s+/u', ' ', (string) ($_POST['description'] ?? ''))),
            'notes'           => trim((string) ($_POST['notes'] ?? '')),
        ];

        $errors = [];

        // The vehicle must belong to the logged-in user (authorization)
        $carId = ctype_digit($values['car_id']) ? (int) $values['car_id'] : 0;
        if (!$carId || !(new Vehicle())->findForUser($carId, $userId)) {
            $errors['car_id'] = 'Choose one of your vehicles.';
        }

        $typeId = ctype_digit($values['service_type_id']) ? (int) $values['service_type_id'] : 0;
        if (!$typeId || !(new ServiceType())->find($typeId)) {
            $errors['service_type_id'] = 'Choose a service type.';
        }

        $date = $values['service_date'];
        if (!valid_date($date))              { $errors['service_date'] = 'Enter a valid date.'; }
        elseif ($date > date('Y-m-d'))       { $errors['service_date'] = 'The service date cannot be in the future.'; }
        elseif ($date < '1950-01-01')        { $errors['service_date'] = 'The service date is too old.'; }

        if ($values['cost'] === '') {
            $errors['cost'] = 'Please enter the cost (use 0 if it was free).';
        } elseif (!preg_match('/^\d{1,8}(\.\d{1,2})?$/', $values['cost'])) {
            $errors['cost'] = 'Enter the cost as a number, for example 1500 or 1500.50.';
        }

        if ($values['mileage'] !== '' && (!ctype_digit($values['mileage']) || (int) $values['mileage'] > 9999999)) {
            $errors['mileage'] = 'Enter the mileage as a whole number from 0 to 9,999,999, or leave it empty.';
        }
        if (str_len($values['description']) > 255) { $errors['description'] = 'Description can be at most 255 characters.'; }
        if (str_len($values['notes']) > 2000)      { $errors['notes'] = 'Notes can be at most 2000 characters.'; }

        return [$values, $errors];
    }

    private function toDbValues(array $v): array
    {
        return [
            'car_id'          => (int) $v['car_id'],
            'service_type_id' => (int) $v['service_type_id'],
            'service_date'    => $v['service_date'],
            'cost'            => number_format((float) $v['cost'], 2, '.', ''),
            'mileage'         => $v['mileage'] === '' ? null : (int) $v['mileage'],
            'description'     => $v['description'] === '' ? null : $v['description'],
            'notes'           => $v['notes'] === '' ? null : $v['notes'],
        ];
    }

    /** A service done at 52,000 km means the vehicle is at least at 52,000 km. */
    private function syncMileage(array $data, int $userId): void
    {
        if ($data['mileage'] !== null) {
            (new Vehicle())->raiseMileage($data['car_id'], $userId, $data['mileage']);
        }
    }
}
