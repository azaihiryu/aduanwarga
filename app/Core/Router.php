<?php

declare(strict_types=1);

class Router
{
    private array $routes = [];

    public function add(string $method, string $path, string $controller, string $action): void
    {
        $this->routes[] = [
            'method'     => strtoupper($method),
            'path'       => trim($path, '/'),
            'controller' => $controller,
            'action'     => $action,
        ];
    }

    public function dispatch(): void
    {
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $path = $this->resolvePath();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $method) {
                continue;
            }

            $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[^/]+)', $route['path']);
            $regex = '#^' . $pattern . '$#';

            if (preg_match($regex, $path, $matches)) {
                $params = [];
                foreach ($matches as $key => $val) {
                    if (!is_int($key)) {
                        $params[$key] = $val;
                    }
                }

                $controllerName = $route['controller'];
                $actionName = $route['action'];
                $controller = new $controllerName();
                $controller->$actionName($params);
                return;
            }
        }

        http_response_code(404);
        $controller = new HomeController();
        $controller->notFoundPage();
    }

    private function resolvePath(): string
    {
        if (isset($_GET['r']) && is_string($_GET['r'])) {
            return trim($_GET['r'], '/');
        }

        $uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $base = BASE_URL;
        if ($base !== '' && strpos($uri, $base) === 0) {
            $uri = substr($uri, strlen($base));
        }

        $uri = str_replace('/index.php', '', $uri);
        return trim($uri, '/');
    }
}
