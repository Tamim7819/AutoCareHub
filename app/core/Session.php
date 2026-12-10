<?php
class Session
{
    private const IDLE_TIMEOUT = 7200;   // log out after 2 hours without any request

    public static function start(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }
        ini_set('session.use_strict_mode', '1');       // reject session IDs the server did not create
        ini_set('session.use_only_cookies', '1');
        session_name('autocarehub_sid');
        session_set_cookie_params([
            'lifetime' => 0,
            'path'     => '/',
            'httponly' => true,                         // JavaScript cannot read the cookie
            'samesite' => 'Lax',                        // helps against CSRF
            'secure'   => !empty($_SERVER['HTTPS']),
        ]);
        session_start();

        // Idle timeout
        $now = time();
        if (isset($_SESSION['_last']) && ($now - $_SESSION['_last']) > self::IDLE_TIMEOUT) {
            $wasLoggedIn = !empty($_SESSION['user_id']);
            $_SESSION = [];
            session_regenerate_id(true);
            if ($wasLoggedIn) {
                self::flash('info', 'You were logged out because you were inactive for a while. Please log in again.');
            }
        }
        $_SESSION['_last'] = $now;
    }

    /** Store a one-time message: Session::flash('success', 'Saved.') */
    public static function flash(string $type, string $message): void
    {
        $_SESSION['_flash'][] = ['type' => $type, 'message' => $message];
    }

    /** Read and clear all flash messages. */
    public static function pullFlash(): array
    {
        $messages = $_SESSION['_flash'] ?? [];
        unset($_SESSION['_flash']);
        return $messages;
    }
}
