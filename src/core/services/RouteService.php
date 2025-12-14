<?php

require_once __DIR__ . "/../../shared/web_utils.php";

class Router
{
    private static ?Router $instance = null;

    private array $routes = [];
    private int $lastRouteIndex = -1;
    private array $globalMiddlewares = [];

    private function __construct()
    {
        $this->globalMiddlewares = config('middlewares', []);
    }

    public static function getInstance(): Router
    {
        if (!self::$instance) {
            self::$instance = new Router();
        }
        return self::$instance;
    }

    public static function get(string $path, $action)
    {
        return self::getInstance()->addRoute('GET', $path, $action);
    }

    public static function post(string $path, $action)
    {
        return self::getInstance()->addRoute('POST', $path, $action);
    }

    public function middlewares(...$middlewares)
    {
        if ($this->lastRouteIndex !== -1) {
            $this->routes[$this->lastRouteIndex]['middleware'] = array_merge(
                $this->routes[$this->lastRouteIndex]['middleware'],
                $middlewares
            );
        }
        return $this;
    }

    public function addRoute(string $method, string $path, $action)
    {
        $fullPath = '/' . trim($path, '/');

        // Parameter regex
        $pattern = preg_replace('#\{([^}/]+)\}#', '([^/]+)', $fullPath);
        $pattern = preg_replace('#\{([^}/]+)\?\}#', '([^/]*)', $pattern);

        // Extract params
        $params = [];
        if (preg_match_all('#\{([^}/]+)\}#', $fullPath, $m)) $params = array_merge($params, $m[1]);
        if (preg_match_all('#\{([^}/]+)\?\}#', $fullPath, $o)) $params = array_merge($params, $o[1]);

        $this->routes[] = [
            'method' => $method,
            'path' => $fullPath,
            'action' => $action,
            'middleware' => [],
            'regex' => '#^' . $pattern . '$#',
            'params' => $params,
        ];

        $this->lastRouteIndex = array_key_last($this->routes);

        return $this;
    }

    protected function runMiddlewareChain(array $middlewares, $action, $request = null)
    {
        $next = array_reduce(
            array_reverse($middlewares),
            fn($next, $mwClass) => fn($request) => (new $mwClass)->handle($request, $next),
            $action
        );

        return $next($request);
    }

    public function dispatch()
    {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        $requestUri = $this->requestURI();

        foreach ($this->routes as $route) {
            if ($route['method'] !== $requestMethod) continue;

            if (preg_match($route['regex'], $requestUri, $matches)) {
                array_shift($matches);
                $params = array_combine($route['params'], $matches);

                $action = fn($request) => is_callable($route['action'])
                    ? call_user_func_array($route['action'], $params)
                    : (is_string($route['action']) ? require $route['action'] : null);

                $middlewares = array_merge($this->globalMiddlewares, $route['middleware'] ?? []);
                return $this->runMiddlewareChain($middlewares, $action, $_REQUEST);
            }
        }

        abort(404, "Route {$requestUri} [{$requestMethod}] not found.");
    }

    private function requestURI()
    {
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        $baseUri = rtrim(base_url(false, false, true), '/');

        if ($baseUri !== '' && $baseUri !== '/' && strpos($requestUri, $baseUri) === 0) {
            $requestUri = substr($requestUri, strlen($baseUri));
        }

        return $requestUri ?: '/';
    }

    public function getRoutes(): array
    {
        return $this->routes;
    }
}
