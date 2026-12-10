<?php
/**
 * Maps "METHOD + URL path" to "Controller@action".
 * Patterns may contain {id}: '/vehicles/{id}/edit' passes the number to the action.
 * One Router class serves both the website (base = BASE_URL) and the API (base = API_URL).
 */
class Router
{
    public static string $current = '/';
    public ?Closure $onError = null;          // called with 404 / 405 instead of showing an HTML error page
    private array $routes = [];

    public function __construct(private string $base = '')
    {
    }

    public function get(string $path, string $handler): void  { $this->add('GET', $path, $handler); }
    public function post(string $path, string $handler): void { $this->add('POST', $path, $handler); }

    private function add(string $method, string $path, string $handler): void
    {
        $regex = '#^' . preg_replace('#\{([a-z_]+)\}#', '(?P<$1>[0-9]+)', $path) . '$#';
        $this->routes[] = ['method' => $method, 'regex' => $regex, 'handler' => $handler];
    }

    public function dispatch(string $method, string $requestUri): void
    {
        $path = (string) parse_url($requestUri, PHP_URL_PATH);
        $base = rtrim($this->base, '/');
        if ($base !== '' && str_starts_with($path, $base)) {
            $path = substr($path, strlen($base));            // remove /AutoCareHub/public
        }
        $path = '/' . trim($path, '/');
        self::$current = $path;

        $pathExists = false;
        foreach ($this->routes as $route) {
            if (!preg_match($route['regex'], $path, $matches)) {
                continue;
            }
            $pathExists = true;
            if ($route['method'] !== $method) {
                continue;
            }
            $params = array_values(array_map('intval', array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY)));
            [$class, $action] = explode('@', $route['handler']);
            (new $class())->$action(...$params);
            return;
        }
        $code = $pathExists ? 405 : 404;
        if ($this->onError) {
            ($this->onError)($code);
            return;
        }
        (new ErrorController())->show($code);
    }
}
