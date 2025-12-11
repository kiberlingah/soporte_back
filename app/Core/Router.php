<?php
namespace App\Core;

class Router {
    private $routes = [];

    public function get($path, $action) {
        $this->addRoute('GET', $path, $action);
    }

    public function post($path, $action) {
        $this->addRoute('POST', $path, $action);
    }

    public function put($path, $action) {
        $this->addRoute('PUT', $path, $action);
    }

    public function delete($path, $action) {
        $this->addRoute('DELETE', $path, $action);
    }

    private function addRoute($method, $path, $action) {
        $this->routes[] = compact('method', 'path', 'action');
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $uri = strtok($_SERVER['REQUEST_URI'], '?');
        

        if ($method == 'OPTIONS') {
            http_response_code(200);
            exit();
        }

        foreach ($this->routes as $route) {
            if ($route['method'] === $method && $route['path'] === $uri) {
                list($class, $method) = $route['action'];
                $controller = new $class();
                return $controller->$method();
            }
        }

        http_response_code(404);
        echo json_encode(["error" => "Ruta no encontrada"]);
    }
}
