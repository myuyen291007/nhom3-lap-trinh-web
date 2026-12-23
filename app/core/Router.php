<?php
class Router {
    private $routes = [];

    public function get($path, $callback) {
        $this->routes['GET'][$this->normalize($path)] = $callback;
    }

    public function post($path, $callback) {
        $this->routes['POST'][$this->normalize($path)] = $callback;
    }

    private function normalize($path) {
        return '/' . trim($path, '/');
    }

    public function dispatch() {
        $method = $_SERVER['REQUEST_METHOD'];
        $url = isset($_GET['url']) ? $this->normalize($_GET['url']) : '/';

        if (isset($this->routes[$method][$url])) {
            $callback = $this->routes[$method][$url];
            if (is_array($callback)) {
                [$controllerName, $action] = $callback;
                require_once __DIR__ . "/../controllers/$controllerName.php";
                $controller = new $controllerName();
                $controller->$action();
                return;
            }
            call_user_func($callback);
        } else {
            http_response_code(404);
            echo "<h1>404 - Không tìm thấy trang</h1><a href='//nhom3-lap-trinh-web/public//public/'>Về trang chủ</a>";
        }
    }
}