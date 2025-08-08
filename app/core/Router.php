<?php

namespace App\Core;

use App\Core\Middleware\Auth;
use App\Core\Middleware\CryptPassword;

class Router
{
    private static array $routes = [];
    private static array $middlewares = [];

    public static function resolve()
    {
        $url = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
        $method = $_SERVER['REQUEST_METHOD'];

        // Charger les middlewares
        require_once ROOT_PATH . "/app/config/middlewares.php";

        // Charger les routes appropriées
        if (str_starts_with($url, 'api/')) {
            require_once ROOT_PATH . "/routes/route.api.php";
            $url = substr($url, 4); // Retirer 'api/' de l'URL
        } else {
            require_once ROOT_PATH . "/routes/route.web.php";
        }

        // Trouver la route correspondante
        foreach (self::$routes as $route => $config) {
            $pattern = self::convertToPattern($route);

            if (
                preg_match($pattern, $url, $matches) &&
                ($config['method'] === $method || $config['method'] === 'ANY')
            ) {

                array_shift($matches); // Retirer le match complet

                // Appliquer les middlewares
                if (!empty($config['middlewares'])) {
                    self::applyMiddlewares($config['middlewares']);
                }

                self::executeRoute($config, $matches);
                return;
            }
        }

        // Gestion des erreurs 404
        if (str_starts_with($_SERVER['REQUEST_URI'], '/api/')) {
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Endpoint not found']);
        } else {
            // ErrorController::error404();
            echo '404 - Page not found';
        }
        http_response_code(404);
    }

    private static function applyMiddlewares(array $middlewares): void
    {
        foreach ($middlewares as $middleware) {
            if (!isset(self::$middlewares[$middleware])) {
                throw new \Exception("Middleware $middleware not registered");
            }

            $middlewareClass = self::$middlewares[$middleware];
            if (is_string($middlewareClass)) {
                $middlewareClass = new $middlewareClass();
            }

            $middlewareClass->handle();
        }
    }

    private static function convertToPattern(string $route): string
    {
        // Gestion des paramètres optionnels : {param?}
        $route = preg_replace('/\{([a-z]+)\?\}/', '(?P<$1>[^/]*)', $route);
        // Gestion des paramètres obligatoires : {param}
        $route = preg_replace('/\{([a-z]+)\}/', '(?P<$1>[^/]+)', $route);

        return '#^' . $route . '$#';
    }

    private static function executeRoute(array $config, array $params = []): void
    {
        if (!class_exists($config['controller'])) {
            throw new \Exception("Controller {$config['controller']} not found");
        }

        if (!method_exists($config['controller'], $config['action'])) {
            throw new \Exception("Method {$config['action']} not found in {$config['controller']}");
        }

        $controller = new $config['controller']();

        $reflection = new \ReflectionMethod($config['controller'], $config['action']);
        $orderedParams = [];

        foreach ($reflection->getParameters() as $param) {
            $name = $param->getName();
            if (isset($params[$name])) {
                $orderedParams[$name] = $params[$name];
            } elseif ($param->isDefaultValueAvailable()) {
                $orderedParams[$name] = $param->getDefaultValue();
            } else {
                throw new \Exception("Missing parameter $name for {$config['controller']}::{$config['action']}");
            }
        }

        call_user_func_array([$controller, $config['action']], $orderedParams);
    }

    public static function addMiddleware(string $name, $middleware): void
    {
        self::$middlewares[$name] = $middleware;
    }

    public static function add(string $route, string $controller, string $action, string $method = 'GET', array $middlewares = []): void
    {
        self::$routes[$route] = [
            'controller' => $controller,
            'action' => $action,
            'method' => strtoupper($method),
            'middlewares' => $middlewares
        ];
    }

    public static function addController(string $prefix, string $controllerClass, array $actions): void
    {
        foreach ($actions as $action => $config) {
            $route = trim($prefix . '/' . ($config['route'] ?? $action), '/');
            self::add(
                $route,
                $controllerClass,
                $action,
                $config['method'] ?? 'GET',
                $config['middlewares'] ?? []
            );
        }
    }
}
