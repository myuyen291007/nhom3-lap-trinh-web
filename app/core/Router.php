<?php
class Router {
    private array $routes = [];

    public function get(string $path, $callback): void {
        $this->routes['GET'][$this->normalize($path)] = $callback;
    }

    public function post(string $path, $callback): void {
        $this->routes['POST'][$this->normalize($path)] = $callback;
    }

    private function normalize(string $path): string {
        return '/' . trim($path, '/');
    }

    public function dispatch(): void {
        $method = $_SERVER['REQUEST_METHOD'];
        $url = isset($_GET['url']) ? $this->normalize($_GET['url']) : '/';

        if (isset($this->routes[$method][$url])) {
            $callback = $this->routes[$method][$url];
            if (is_array($callback)) {
                [$controllerName, $action] = $callback;
                require_once __DIR__ . "/../Controllers/$controllerName.php";
                $controller = new $controllerName();
                $controller->$action();
                return;
            }
            call_user_func($callback);
        } else {
            http_response_code(404);
            echo "<h1>404 - Không tìm thấy trang</h1><a href='/nhom3-lap-trinh-web/public/'>Về trang chủ</a>";
        }
    }
}