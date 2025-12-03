<?php

namespace App\Core;

class Router
{
    private static $routes = [];

    public static function get($uri, $action)
    {
        self::$routes['GET'][$uri] = $action;
    }

    public static function post($uri, $action)
    {
        self::$routes['POST'][$uri] = $action;
    }

    public static function put($uri, $action)
    {
        self::$routes['PUT'][$uri] = $action;
    }

    public static function delete($uri, $action)
    {
        self::$routes['DELETE'][$uri] = $action;
    }

    public static function dispatch()
    {
        $uri = $_SERVER['REQUEST_URI'];
        $method = $_SERVER['REQUEST_METHOD'];

        // Remove query string
        $uri = parse_url($uri, PHP_URL_PATH);
        
        // Remove base path if needed
        $uri = trim($uri, '/');

        if (isset(self::$routes[$method][$uri])) {
            $action = self::$routes[$method][$uri];
            $controllerMethod = explode('@', $action);
            $controllerName = 'App\\Controllers\\' . $controllerMethod[0];
            $methodName = $controllerMethod[1];

            $controller = new $controllerName();
            $controller->$methodName();
        } else {
            http_response_code(404);
            echo "404 - Page Not Found";
        }
    }
}