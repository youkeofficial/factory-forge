<?php

namespace App\Core;

use App\Core\Http\Request;
use App\Core\Http\Response;

class Router
{
    private static array $routes = [
        'GET' => [],
        'POST' => [],
        'PUT' => [],
        'DELETE' => []
    ];
    /**
     * Définir une route GET
     */
    public static function get(string $uri, callable|array $action): void
    {
        self::$routes['GET'][$uri] = $action;
    }

    /**
     * Définir une route POST
     */
    public static function post(string $uri, callable|array $action): void
    {
        self::$routes['POST'][$uri] = $action;
    }
    public static function put(string $uri, callable|array $action): void
    {
        self::$routes['PUT'][$uri] = $action;
    }

    public static function delete(string $uri, callable|array $action): void
    {
        self::$routes['DELETE'][$uri] = $action;
    }
    /**
     * Lancer le routeur
     */
    public static function dispatch(): void
    {
        $request = new Request();
        $method = $request->method();
        $path = $request->input('route' ?? '');

        foreach (self::$routes[$method] as $routePattern => $action) {
            $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '(?P<$1>[^/]+)', $routePattern);
            $pattern = "#^$pattern$#";
            if(!is_null($path) && preg_match($pattern, $path, $matches)) {
                // Extraire les paramètres dynamiques
                $params = [];
                foreach ($matches as $key => $value) {
                    if (!is_int($key)) {
                        $params[$key] = $value;
                    }
                }

                // Closure
                if (is_callable($action)) {
                    $response = call_user_func($action, $request, $params);
                    if ($response) {
                        $response->send();
                    }
                    return;
                }

                // Controller [Class, method]
                if (is_array($action) && count($action) === 2) {
                    [$controller, $methodName] = $action;
                    if (!class_exists($controller) || !method_exists($controller, $methodName)) {
                        http_response_code(500);
                        echo "500 - Controller or method not found";
                        return;
                    }
                    $controllerInstance = new $controller();
                    $response = call_user_func([$controllerInstance, $methodName], $request, $params);
                    if ($response instanceof Response) {
                        $response->send();
                    }
                    return;
                }

                http_response_code(500);
                echo "500 - Invalid route configuration";
                return;
            }
        }

        http_response_code(404);
        echo "404 - Route not found";
    }
}
