<?php
/** Who is logged in? All login state lives in the server-side session. */
class Auth
{
    /** Call right after the password was verified (or the account was created). */
    public static function login(array $user): void
    {
        session_regenerate_id(true);          // new session ID => prevents session fixation
        unset($_SESSION['_csrf']);            // fresh CSRF token for the logged-in session
        $_SESSION['user_id']   = (int) $user['id'];
        $_SESSION['user_name'] = (string) $user['name'];
    }

    public static function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        Session::start();                     // new empty session (needed for the "logged out" flash message)
        session_regenerate_id(true);
    }

    public static function check(): bool
    {
        return !empty($_SESSION['user_id']);
    }

    public static function id(): ?int
    {
        return self::check() ? (int) $_SESSION['user_id'] : null;
    }

    public static function name(): ?string
    {
        return self::check() ? (string) ($_SESSION['user_name'] ?? '') : null;
    }
}
