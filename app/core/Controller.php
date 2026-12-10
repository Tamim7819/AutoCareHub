<?php
/** Base class for all controllers. Controllers contain the logic; views contain the HTML. */
abstract class Controller
{
    /**
     * Render a view inside a layout.
     * $view   = file under app/views, without .php (e.g. 'landing/index')
     * $layout = 'public' | 'app' | null
     */
    protected function view(string $view, array $data = [], ?string $layout = 'public'): void
    {
        $viewFile = APP_PATH . '/views/' . $view . '.php';
        if (!is_file($viewFile)) {
            throw new RuntimeException("View not found: $view");
        }
        extract($data, EXTR_SKIP);              // array keys become variables ($title, $cars, ...)
        ob_start();
        require $viewFile;
        $content = ob_get_clean();              // page body as a string

        if ($layout === null) {
            echo $content;
            return;
        }
        require APP_PATH . '/views/layouts/' . $layout . '.php';
    }

    protected function redirect(string $path): never
    {
        header('Location: ' . url($path));
        exit;
    }

    protected function json(array $data, int $status = 200): never
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    /** Stop and show an error page (404, 403, 405...). */
    protected function abort(int $code, ?string $message = null): never
    {
        $defaults = [403 => 'Access denied.', 404 => 'The page you are looking for does not exist.', 405 => 'This action is not allowed.'];
        http_response_code($code);
        $this->view('errors/error', [
            'title'   => 'Error ' . $code,
            'code'    => $code,
            'message' => $message ?? ($defaults[$code] ?? 'Something went wrong.'),
        ], Auth::check() ? 'app' : 'public');
        exit;
    }

    /** Protected pages: redirect guests to the login page. Returns the logged-in user's ID. */
    protected function requireAuth(): int
    {
        if (!Auth::check()) {
            Session::flash('info', 'Please log in to continue.');
            $this->redirect('/login');
        }
        // Stop the browser caching private pages (Back button after logout must not show them)
        header('Cache-Control: no-store, no-cache, must-revalidate');
        header('Pragma: no-cache');
        return Auth::id();
    }

    /** Login/register pages: send already logged-in users to the dashboard. */
    protected function requireGuest(): void
    {
        if (Auth::check()) {
            $this->redirect('/dashboard');
        }
    }

    /** Call at the start of every POST action. */
    protected function verifyCsrf(): void
    {
        if (!Csrf::verify($_POST['_token'] ?? null)) {
            $this->abort(403, 'Your form expired or is invalid. Go back, reload the page and try again.');
        }
    }
}
