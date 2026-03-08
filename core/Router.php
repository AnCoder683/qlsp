<?php

class Router {

    private static $routes = [];

    public static function get($path, $action) {
        self::$routes['GET'][$path] = $action;
    }

    public static function dispatch() {

        $url = $_GET['url'] ?? '/';
        $url = trim($url, '/');

        $segments = explode('/', $url);

        foreach (self::$routes['GET'] as $route => $action) {

            $routeParts = explode('/', trim($route,'/'));

            if (count($segments) != count($routeParts)) continue;

            $params = [];
            $match = true;

            foreach ($routeParts as $i => $part) {

                if (str_starts_with($part, "{")) {
                    $params[] = $segments[$i];
                } elseif ($part != $segments[$i]) {
                    $match = false;
                    break;
                }

            }

            if ($match) {

                list($controller, $method) = explode('@', $action);

                require_once "controllers/$controller.php";

                $obj = new $controller();

                call_user_func_array([$obj,$method], $params);

                return;
            }
        }

        echo "404 Not Found";
    }
}