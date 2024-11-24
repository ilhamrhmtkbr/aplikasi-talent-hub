<?php

namespace Nama\NameSpace\Nya\Apa\App;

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
        // $path = "/";

        // if (isset($_SERVER['PATH_INFO'])) {
        //     $path = $_SERVER['PATH_INFO'];
        // }
        // $method = $_SERVER['REQUEST_METHOD'];

        // Menampilkan mappingnya aja
        // foreach (self::$routes as $route) {
        //     if ($path == $route['path'] && $method == $route['method']) {
        //         echo "CONTROLLER : " . $route['controller'] . ", FUNCTION : " . $route['function'];
        //         return;
        //     }
        // }

        // foreach (self::$routes as $route) {
        //     if ($path == $route['path'] && $method == $route['method']) {

        //         $controller = new $route['controller'];
        //         $function = $route['function'];
        //         $controller->$function();

        //         return;
        //     }
        // }

        // http_response_code(404);
        // echo "CONTROLLER NOT FOUND";

        // ========== Menggunakan ReGex ==========
        // $path = "/";

        // if (isset($_SERVER['PATH_INFO'])) {
        //     $path = $_SERVER['PATH_INFO'];
        // }
        // $method = $_SERVER['REQUEST_METHOD'];

        // foreach (self::$routes as $route) {
        //     $pattern = '#^' . $route['path'] . '$#';
        //     if (preg_match($pattern, $path, $variables) && $method == $route['method']) {

        //         $controller = new $route['controller'];
        //         $function = $route['function'];
        //         $controller->$function();

        //         return;
        //     }
        // }

        // http_response_code(404);
        // echo "CONTROLLER NOT FOUND";
        // ========== Menggunakan ReGex ==========


        // ========== Mengirim Variable ke Controller ==========
        // $path = "/";

        // if (isset($_SERVER['PATH_INFO'])) {
        //     $path = $_SERVER['PATH_INFO'];
        // }
        // $method = $_SERVER['REQUEST_METHOD'];

        // foreach (self::$routes as $route) {
        //     $pattern = '#^' . $route['path'] . '$#';
        //     if (preg_match($pattern, $path, $variables) && $method == $route['method']) {

        //         $function = $route['function']; 
        //         $controller = new $route['controller'];

        //         array_shift($variables); // menghapus data yang pertamanya
        //         call_user_func_array([$controller, $function], $variables); 
        //         // isi dari $variables adalah path aslinya, jadi harus di array shift

        //         return;
        //     }
        // }

        // http_response_code(404);
        // echo "CONTROLLER NOT FOUND";
        // ========== Mengirim Variable ke Controller ==========



        // ========== MiddleWare ==========
        $path = "/";
        echo $_SERVER['PATH_INFO'];

        if (isset($_SERVER['PATH_INFO'])) {
            $path = $_SERVER['PATH_INFO'];
        }
        $method = $_SERVER['REQUEST_METHOD'];

        foreach (self::$routes as $route) {
            $pattern = '#^' . $route['path'] . '$#';
            if (preg_match($pattern, $path, $variables) && $method == $route['method']) {

                // call middleware
                foreach ($route['middleware'] as $middleware) {
                    $instance = new $middleware;
                    $instance->before();
                }

                $function = $route['function'];
                $controller = new $route['controller'];

                array_shift($variables); // menghapus data yang pertamanya
                call_user_func_array([$controller, $function], $variables);
                // isi dari $variables adalah path aslinya, jadi harus di array shift

                return;
            }
        }

        http_response_code(404);
        echo "CONTROLLER NOT FOUND";
        // ========== MiddleWare ==========
    }
}
