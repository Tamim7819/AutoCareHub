<?php
class AuthController extends Controller
{
    private const MAX_ATTEMPTS = 5;      // failed logins allowed ...
    private const LOCK_SECONDS = 300;    // ... then locked out for 5 minutes

    // A real bcrypt hash of a random string. Used when the email does not exist so that
    // the response takes the same time and attackers cannot discover which emails are registered.
    private const DUMMY_HASH = '$2y$10$KrIsKs95JYXkf0gXEBeQbebn5gLO4UTVn6dDtKvpBSgPnA5UVUgHa';

    // ---------- Register ----------
    public function showRegister(): void
    {
        $this->requireGuest();
        $this->view('auth/register', ['title' => 'Create account', 'old' => [], 'errors' => []]);
    }

    public function register(): void
    {
        $this->requireGuest();
        $this->verifyCsrf();

        $name     = trim((string) ($_POST['name'] ?? ''));
        $email    = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');
        $confirm  = (string) ($_POST['password_confirm'] ?? '');

        $errors = [];
        $nameLength = str_len($name);
        if ($name === '')           { $errors['name'] = 'Please enter your name.'; }
        elseif ($nameLength > 100)  { $errors['name'] = 'Name can be at most 100 characters.'; }

        if ($email === '')                                                   { $errors['email'] = 'Please enter your email address.'; }
        elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) { $errors['email'] = 'Enter a valid email address.'; }

        if (strlen($password) < 8)       { $errors['password'] = 'Password must be at least 8 characters.'; }
        elseif (strlen($password) > 72)  { $errors['password'] = 'Password can be at most 72 characters.'; }   // bcrypt limit

        if ($confirm !== $password) { $errors['password_confirm'] = 'The two passwords do not match.'; }

        $users = new User();
        if (!isset($errors['email']) && $users->findByEmail($email)) {
            $errors['email'] = 'An account with this email already exists.';
        }

        if ($errors) {
            http_response_code(422);
            $this->view('auth/register', ['title' => 'Create account', 'old' => ['name' => $name, 'email' => $email], 'errors' => $errors]);
            return;
        }

        try {
            $id = $users->create($name, $email, password_hash($password, PASSWORD_DEFAULT));
        } catch (PDOException $e) {
            if (($e->errorInfo[1] ?? 0) === 1062) {   // two people registering the same email at the same moment
                http_response_code(422);
                $this->view('auth/register', ['title' => 'Create account', 'old' => ['name' => $name, 'email' => $email],
                    'errors' => ['email' => 'An account with this email already exists.']]);
                return;
            }
            throw $e;
        }

        Auth::login(['id' => $id, 'name' => $name]);
        Session::flash('success', 'Welcome to ' . APP_NAME . ', ' . $name . '! Your account is ready.');
        $this->redirect('/dashboard');
    }

    // ---------- Login ----------
    public function showLogin(): void
    {
        $this->requireGuest();
        $this->view('auth/login', ['title' => 'Log in', 'old' => [], 'errors' => []]);
    }

    public function login(): void
    {
        $this->requireGuest();
        $this->verifyCsrf();

        $email    = strtolower(trim((string) ($_POST['email'] ?? '')));
        $password = (string) ($_POST['password'] ?? '');

        $wait = $this->lockRemaining();
        if ($wait > 0) {
            http_response_code(429);
            $minutes = (int) ceil($wait / 60);
            $this->view('auth/login', ['title' => 'Log in', 'old' => ['email' => $email],
                'errors' => ['form' => "Too many failed attempts. Please try again in $minutes minute" . ($minutes === 1 ? '' : 's') . '.']]);
            return;
        }

        $users = new User();
        $user  = $users->findByEmail($email);
        $valid = password_verify($password, $user['password_hash'] ?? self::DUMMY_HASH) && $user !== null;

        if (!$valid) {
            $this->recordFailure();
            http_response_code(401);
            $this->view('auth/login', ['title' => 'Log in', 'old' => ['email' => $email],
                'errors' => ['form' => 'Invalid email or password.']]);   // same message for both cases on purpose
            return;
        }

        // Upgrade old hashes automatically if PHP's default algorithm/cost changed
        if (password_needs_rehash($user['password_hash'], PASSWORD_DEFAULT)) {
            $users->updatePasswordHash((int) $user['id'], password_hash($password, PASSWORD_DEFAULT));
        }

        unset($_SESSION['_login_fail']);
        Auth::login($user);
        $this->redirect('/dashboard');
    }

    // ---------- Logout (POST + CSRF, so another site cannot log you out) ----------
    public function logout(): void
    {
        $this->verifyCsrf();
        Auth::logout();
        Session::flash('success', 'You have been logged out.');
        $this->redirect('/login');
    }

    // ---------- Brute-force protection (per browser session) ----------
    private function lockRemaining(): int
    {
        $a = $_SESSION['_login_fail'] ?? null;
        if (!$a || $a['count'] < self::MAX_ATTEMPTS) {
            return 0;
        }
        $left = self::LOCK_SECONDS - (time() - $a['last']);
        if ($left <= 0) {
            unset($_SESSION['_login_fail']);
            return 0;
        }
        return $left;
    }

    private function recordFailure(): void
    {
        $a = $_SESSION['_login_fail'] ?? ['count' => 0, 'last' => 0];
        $a['count']++;
        $a['last'] = time();
        $_SESSION['_login_fail'] = $a;
    }
}
