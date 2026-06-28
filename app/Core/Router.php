<?php
namespace App\Core;

class Router {
    private $routes = [];

    // Registers a GET route
    public function get($path, $handler) {
        $this->routes['GET'][$this->formatRoute($path)] = $handler;
    }

    // Registers a POST route
    public function post($path, $handler) {
        $this->routes['POST'][$this->formatRoute($path)] = $handler;
    }

    // Helper to format routes consistently
    private function formatRoute($route) {
        return '/' . rtrim(ltrim($route, '/'), '/');
    }

    // Resolves and dispatches the request
    public function dispatch() {
        $requestMethod = $_SERVER['REQUEST_METHOD'];
        if ($requestMethod === 'HEAD') {
            $requestMethod = 'GET';
        }
        $requestUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        
        // Strip subdirectory path if any (in case project runs inside a subfolder)
        // Find folder containing index.php relative to server document root
        $scriptName = dirname($_SERVER['SCRIPT_NAME']);
        if ($scriptName !== '/' && strpos($requestUri, $scriptName) === 0) {
            $requestUri = substr($requestUri, strlen($scriptName));
        }

        $formattedUri = $this->formatRoute($requestUri);

        // Direct matching
        if (isset($this->routes[$requestMethod][$formattedUri])) {
            http_response_code(200);
            $handler = $this->routes[$requestMethod][$formattedUri];
            return $this->executeHandler($handler);
        }

        // Dynamic parameter matching (e.g. /blog/{slug})
        foreach ($this->routes[$requestMethod] ?? [] as $routePattern => $handler) {
            $pattern = preg_replace('/\{([a-zA-Z0-9_]+)\}/', '(?P<$1>[a-zA-Z0-9_\-]+)', $routePattern);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $formattedUri, $matches)) {
                http_response_code(200);
                $params = array_filter($matches, 'is_string', ARRAY_FILTER_USE_KEY);
                return $this->executeHandler($handler, $params);
            }
        }

        // Route not found
        http_response_code(404);
        if (file_exists(APP_ROOT . '/Views/public/404.php')) {
            require_once APP_ROOT . '/Views/public/404.php';
        } else {
            echo "404 Not Found";
        }
        exit;
    }

    private function executeHandler($handler, $params = []) {
        if (is_callable($handler)) {
            return call_user_func_array($handler, $params);
        }

        if (is_string($handler)) {
            list($controllerName, $method) = explode('@', $handler);
            $fullControllerClass = "App\\Controllers\\" . $controllerName;

            if (class_exists($fullControllerClass)) {
                $controller = new $fullControllerClass();
                if (method_exists($controller, $method)) {
                    return call_user_func_array([$controller, $method], $params);
                } else {
                    die("Method {$method} not found in controller {$fullControllerClass}");
                }
            } else {
                die("Controller class {$fullControllerClass} not found");
            }
        }

        die("Invalid route handler defined");
    }
}
