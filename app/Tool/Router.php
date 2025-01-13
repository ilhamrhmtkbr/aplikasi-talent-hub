<?php

namespace ilhamrhmtkbr\App\Tool;

use ilhamrhmtkbr\App\Facade\Request;
use ilhamrhmtkbr\App\Helper\UrlHelper;

class Router
{
    private static array $routes = [];

    public static function add(
        string $method,
        string $path,
        string $controller,
        string $function,
        array $middleware = []
    ): void {
        self::$routes[] = [
            'method' => $method,
            'path' => $path,
            'controller' => $controller,
            'function' => $function,
            'middleware' => $middleware
        ];
    }

    public static function run(): void
    {
        $path = UrlHelper::getPathInfo();

        $method = $_SERVER['REQUEST_METHOD'];

        foreach (self::$routes as $route) {
            $pattern = '#^' . $route['path'] . '$#'; // kata kunci
            // $path = '/user/login'; // URL yang diminta

            if (isset($_POST['_method']) && $_POST['_method'] == 'DELETE') {
                if (preg_match($pattern, $path, $variables) && $_POST['_method'] == $route['method']) {
                    foreach ($route['middleware'] as $middleware) {
                        $instance = new $middleware;
                        $instance->before();
                    }

                    // Inject Request and call the function
                    $function = $route['function'];
                    $controller = new $route['controller'];

                    $request = new Request();
                    array_shift($variables);
                    array_unshift($variables, $request);

                    call_user_func_array([$controller, $function], $variables);
                    return;
                }
            } else if (preg_match($pattern, $path, $variables) && $method == $route['method']) {
                // maka $variables = ['/user/login']
                // call middleware
                foreach ($route['middleware'] as $middleware) {
                    $instance = new $middleware;
                    $instance->before();
                }

                // Inject Request and call the function
                $function = $route['function'];
                $controller = new $route['controller'];

                $request = new Request();
                array_shift($variables);
                array_unshift($variables, $request);

                call_user_func_array([$controller, $function], $variables);
                return;
            }
        }

        // kalo route tidak ditemukan jaga jaga

        $similarUrl = null;
        $min = PHP_INT_MAX;
        foreach (self::$routes as $route) {
            if ($route['method'] == 'GET') {
                $distance = levenshtein($path, $route['path']); // Gunakan $route['path']
                if ($distance < $min) {
                    $min = $distance;
                    $similarUrl = $route['path']; // Simpan hanya path
                }
            }
        }

        View::redirect($similarUrl);
    }
}
