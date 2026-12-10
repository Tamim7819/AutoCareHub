<?php
class ReminderController extends Controller
{
    public function index(): void
    {
        $userId   = $this->requireAuth();
        $options  = (new Vehicle())->options($userId);
        $reminders = new Reminder();

        $carId = (int) ($_GET['vehicle'] ?? 0);
        if (!in_array($carId, array_map('intval', array_column($options, 'id')), true)) {
            $carId = 0;
        }
        $status = (string) ($_GET['status'] ?? '');
        if (!in_array($status, Reminder::STATUSES, true)) {
            $status = '';
        }

        $this->view('reminders/index', [
            'title'    => 'Maintenance Reminders',
            'vehicles' => $options,
            'carId'    => $carId,
            'status'   => $status,
            'counts'   => $reminders->counts($userId),
            'items'    => $reminders->listForUser($userId, $carId ?: null, $status ?: null),
        ], 'app');
    }

    public function create(): void
    {
        $userId  = $this->requireAuth();
        $options = (new Vehicle())->options($userId);
        if (!$options) {
            Session::flash('info', 'Add a vehicle first, then you can set reminders for it.');
            $this->redirect('/vehicles/create');
        }
        $ids = array_map('intval', array_column($options, 'id'));
        $pre = (int) ($_GET['vehicle'] ?? 0);
        $carId = in_array($pre, $ids, true) ? $pre : (count($ids) === 1 ? $ids[0] : '');

        $this->renderForm('create', ['car_id' => (string) $carId, 'service_type_id' => '', 'due_date' => '', 'notes' => ''], [], 200, 0, $userId);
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
        (new Reminder())->create($data);
        Session::flash('success', 'Reminder added.');
        $this->redirect('/vehicles/' . $data['car_id']);
    }

    public function edit(int $id): void
    {
        $userId = $this->requireAuth();
        $r = $this->ownedReminder($id, $userId);
        $this->renderForm('edit', [
            'car_id' => (string) $r['car_id'], 'service_type_id' => (string) $r['service_type_id'],
            'due_date' => $r['due_date'], 'notes' => (string) $r['notes'],
        ], [], 200, $id, $userId);
    }

    public function update(int $id): void
    {
        $userId = $this->requireAuth();
        $this->verifyCsrf();
        $this->ownedReminder($id, $userId);
        [$values, $errors] = $this->readInput($userId);
        if ($errors) {
            $this->renderForm('edit', $values, $errors, 422, $id, $userId);
            return;
        }
        $data = $this->toDbValues($values);
        (new Reminder())->update($id, $userId, $data);
        Session::flash('success', 'Reminder updated.');
        $this->redirect('/vehicles/' . $data['car_id']);
    }

    public function complete(int $id): void
    {
        $this->toggle($id, true, 'Reminder marked as completed.');
    }

    public function reopen(int $id): void
    {
        $this->toggle($id, false, 'Reminder reopened.');
    }

    public function delete(int $id): void
    {
        $userId = $this->requireAuth();
        $this->verifyCsrf();
        $r = $this->ownedReminder($id, $userId);
        (new Reminder())->delete($id, $userId);
        Session::flash('success', 'Reminder deleted.');
        $this->goBack($r['car_id']);
    }

    // ------------------------------------------------------------------ helpers

    private function toggle(int $id, bool $completed, string $message): void
    {
        $userId = $this->requireAuth();
        $this->verifyCsrf();
        $r = $this->ownedReminder($id, $userId);
        (new Reminder())->setCompleted($id, $userId, $completed);
        Session::flash('success', $message);
        $this->goBack($r['car_id']);
    }

    /** Return to the page the user came from (whitelisted values only, no open redirect). */
    private function goBack(int $carId): never
    {
        $this->redirect(($_POST['from'] ?? '') === 'vehicle' ? '/vehicles/' . $carId : '/reminders');
    }

    private function ownedReminder(int $id, int $userId): array
    {
        $r = (new Reminder())->findForUser($id, $userId);
        if (!$r) {
            $this->abort(404, 'Reminder not found.');
        }
        return $r;
    }

    private function renderForm(string $mode, array $values, array $errors, int $status, int $id, int $userId): void
    {
        http_response_code($status);
        $this->view('reminders/form', [
            'title'      => $mode === 'edit' ? 'Edit Reminder' : 'Add Reminder',
            'mode'       => $mode,
            'id'         => $id,
            'values'     => $values,
            'errors'     => $errors,
            'vehicles'   => (new Vehicle())->options($userId),
            'categories' => (new ServiceType())->forReminders(),
        ], 'app');
    }

    private function readInput(int $userId): array
    {
        $values = [
            'car_id'          => trim((string) ($_POST['car_id'] ?? '')),
            'service_type_id' => trim((string) ($_POST['service_type_id'] ?? '')),
            'due_date'        => trim((string) ($_POST['due_date'] ?? '')),
            'notes'           => trim(preg_replace('/\s+/u', ' ', (string) ($_POST['notes'] ?? ''))),
        ];
        $errors = [];

        $carId = ctype_digit($values['car_id']) ? (int) $values['car_id'] : 0;
        if (!$carId || !(new Vehicle())->findForUser($carId, $userId)) {
            $errors['car_id'] = 'Choose one of your vehicles.';
        }

        // Only categories that are allowed for reminders (not "Repair" / "Other")
        $typeId = ctype_digit($values['service_type_id']) ? (int) $values['service_type_id'] : 0;
        $type   = $typeId ? (new ServiceType())->find($typeId) : null;
        if (!$type || !$type['for_reminder']) {
            $errors['service_type_id'] = 'Choose a category.';
        }

        $due = $values['due_date'];
        if (!valid_date($due))                                      { $errors['due_date'] = 'Enter a valid due date.'; }
        elseif ($due < '2000-01-01' || $due > date('Y-m-d', strtotime('+10 years'))) { $errors['due_date'] = 'The due date must be within the next 10 years.'; }

        if (str_len($values['notes']) > 255) { $errors['notes'] = 'Notes can be at most 255 characters.'; }
        return [$values, $errors];
    }

    private function toDbValues(array $v): array
    {
        return [
            'car_id'          => (int) $v['car_id'],
            'service_type_id' => (int) $v['service_type_id'],
            'due_date'        => $v['due_date'],
            'notes'           => $v['notes'] === '' ? null : $v['notes'],
        ];
    }
}
