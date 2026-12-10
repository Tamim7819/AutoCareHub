<?php
class ProfileController extends Controller
{
    public function show(): void
    {
        $userId = $this->requireAuth();
        $this->renderPage($userId, [], [], []);
    }

    public function update(): void
    {
        $userId = $this->requireAuth();
        $this->verifyCsrf();

        $name  = trim(preg_replace('/\s+/u', ' ', (string) ($_POST['name'] ?? '')));
        $phone = trim((string) ($_POST['phone'] ?? ''));
        $errors = [];
        if ($name === '')                  { $errors['name'] = 'Please enter your name.'; }
        elseif (str_len($name) > 100)      { $errors['name'] = 'Name can be at most 100 characters.'; }
        if ($phone !== '' && !preg_match('/^[0-9+\-\s()]{6,20}$/', $phone)) {
            $errors['phone'] = 'Enter a valid phone number (6-20 digits, may include + - and spaces) or leave it empty.';
        }
        if ($errors) {
            http_response_code(422);
            $this->renderPage($userId, ['name' => $name, 'phone' => $phone], $errors, []);
            return;
        }
        (new User())->updateProfile($userId, $name, $phone === '' ? null : $phone);
        $_SESSION['user_name'] = $name;
        Session::flash('success', 'Profile updated.');
        $this->redirect('/profile');
    }

    public function password(): void
    {
        $userId = $this->requireAuth();
        $this->verifyCsrf();

        $current = (string) ($_POST['current_password'] ?? '');
        $new     = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['new_password_confirm'] ?? '');

        $errors = [];
        $hash = (new User())->passwordHash($userId);
        if (!$hash || !password_verify($current, $hash)) { $errors['current_password'] = 'Your current password is incorrect.'; }
        if (strlen($new) < 8)            { $errors['new_password'] = 'New password must be at least 8 characters.'; }
        elseif (strlen($new) > 72)       { $errors['new_password'] = 'New password can be at most 72 characters.'; }
        elseif ($new === $current)       { $errors['new_password'] = 'Choose a password different from the current one.'; }
        if ($confirm !== $new)           { $errors['new_password_confirm'] = 'The two passwords do not match.'; }

        if ($errors) {
            http_response_code(422);
            $this->renderPage($userId, [], [], $errors);
            return;
        }
        (new User())->updatePasswordHash($userId, password_hash($new, PASSWORD_DEFAULT));
        session_regenerate_id(true);               // new session ID after a credential change
        Session::flash('success', 'Password changed.');
        $this->redirect('/profile');
    }

    private function renderPage(int $userId, array $values, array $profileErrors, array $passwordErrors): void
    {
        $user = (new User())->findById($userId);
        $totals = (new Report())->totals($userId);
        $this->view('profile/index', [
            'title'          => 'Profile',
            'user'           => $user,
            'values'         => $values + ['name' => $user['name'], 'phone' => (string) $user['phone']],
            'totals'         => $totals,
            'profileErrors'  => $profileErrors,
            'passwordErrors' => $passwordErrors,
        ], 'app');
    }
}
