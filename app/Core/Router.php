<?php
/**
 * URL Router
 * Handles routing of requests to appropriate controllers
 */

class Router {
    private $routes = [];
    private $currentRoute = null;
    private $params = [];

    /**
     * Register a GET route
     */
    public function get($path, $handler) {
        return $this->registerRoute('GET', $path, $handler);
    }

    /**
     * Register a POST route
     */
    public function post($path, $handler) {
        return $this->registerRoute('POST', $path, $handler);
    }

    /**
     * Register a PUT route
     */
    public function put($path, $handler) {
        return $this->registerRoute('PUT', $path, $handler);
    }

    /**
     * Register a DELETE route
     */
    public function delete($path, $handler) {
        return $this->registerRoute('DELETE', $path, $handler);
    }

    /**
     * Register any method route
     */
    public function any($path, $handler) {
        return $this->registerRoute('ANY', $path, $handler);
    }

    /**
     * Register a route
     */
    private function registerRoute($method, $path, $handler) {
        // Normalize path
        $path = '/' . trim($path, '/');

        if (!isset($this->routes[$method])) {
            $this->routes[$method] = [];
        }

        $this->routes[$method][$path] = $handler;
        return $this;
    }

    /**
     * Match and dispatch request
     */
    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Remove base URL from URI
        $basePath = str_replace('index.php', '', $_SERVER['SCRIPT_NAME']);
        $uri = substr($uri, strlen($basePath));

        // Normalize URI
        $uri = '/' . trim($uri, '/');

        // Try to match route
        $route = $this->matchRoute($method, $uri);

        if ($route === null) {
            $this->notFound();
            return;
        }

        $this->currentRoute = $route;
        $this->dispatchRoute($route);
    }

    /**
     * Match a route
     */
    private function matchRoute($method, $uri) {
        // Try exact match first
        if (isset($this->routes[$method][$uri])) {
            return $this->routes[$method][$uri];
        }

        // Try ANY method
        if (isset($this->routes['ANY'][$uri])) {
            return $this->routes['ANY'][$uri];
        }

        // Try pattern matching
        if (isset($this->routes[$method])) {
            foreach ($this->routes[$method] as $pattern => $handler) {
                if ($this->matchPattern($pattern, $uri)) {
                    return $handler;
                }
            }
        }

        if (isset($this->routes['ANY'])) {
            foreach ($this->routes['ANY'] as $pattern => $handler) {
                if ($this->matchPattern($pattern, $uri)) {
                    return $handler;
                }
            }
        }

        return null;
    }

    /**
     * Match URI against pattern
     */
    private function matchPattern($pattern, $uri) {
        $pattern = preg_quote($pattern, '#');
        $pattern = preg_replace('#\\\\{([a-zA-Z_][a-zA-Z0-9_]*?)\\}#', '([a-zA-Z0-9_-]+)', $pattern);
        $pattern = '#^' . $pattern . '$#';

        if (preg_match($pattern, $uri, $matches)) {
            array_shift($matches);
            $this->params = $matches;
            return true;
        }

        return false;
    }

    /**
     * Dispatch route to controller
     */
    private function dispatchRoute($handler) {
        if (is_callable($handler)) {
            call_user_func_array($handler, $this->params);
            return;
        }

        if (is_string($handler)) {
            list($controller, $method) = explode('@', $handler);

            $controllerPath = APP_PATH . '/Controllers/' . str_replace('\\', '/', $controller) . '.php';

            if (!file_exists($controllerPath)) {
                $this->notFound("Controller not found: $controller");
                return;
            }

            require_once $controllerPath;

            $controllerName = '\\App\\Controllers\\' . $controller;
            $controllerInstance = new $controllerName();

            if (!method_exists($controllerInstance, $method)) {
                $this->notFound("Method not found: $method in $controller");
                return;
            }

            call_user_func_array([$controllerInstance, $method], $this->params);
            return;
        }

        $this->notFound();
    }

    /**
     * Handle 404 not found
     */
    private function notFound($message = 'Page not found') {
        http_response_code(404);
        if (SHOW_ERRORS) {
            echo '<h1>404 - ' . $message . '</h1>';
        } else {
            echo '<h1>404 - Page Not Found</h1>';
        }
        exit;
    }

    /**
     * Get URL for a route
     */
    public function url($path, $params = []) {
        $url = BASE_URL . '/' . trim($path, '/');

        foreach ($params as $key => $value) {
            $url = str_replace('{' . $key . '}', $value, $url);
        }

        return $url;
    }

    /**
     * Get current route parameters
     */
    public function getParams() {
        return $this->params;
    }

    /**
     * Get parameter by name
     */
    public function getParam($index, $default = null) {
        return $this->params[$index] ?? $default;
    }
}
