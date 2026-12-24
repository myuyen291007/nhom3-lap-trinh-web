<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

class Auth {
    public static function csrfToken() {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }

    public static function verifyCsrf() {
        $token = $_POST['csrf_token'] ?? '';
        if (empty($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(403);
            die("Lỗi bảo mật: CSRF token không hợp lệ!");
        }
    }

    public static function check() {
        return isset($_SESSION['user']);
    }

    public static function user() {
        return $_SESSION['user'] ?? null;
    }

    public static function requireLogin() {
        if (!self::check()) {
<<<<<<< HEAD
            header("Location: /nhom3-lap-trinh-web/public/login");
=======
            header("Location: //nhom3-lap-trinh-web/public//public/login");
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
            exit;
        }
    }

    public static function requireRole(array $roles) {
        self::requireLogin();
        if (!in_array($_SESSION['user']['role'], $roles)) {
            http_response_code(403);
<<<<<<< HEAD
            die("<h1>403 - Truy cập bị từ chối</h1><p>Bạn không có quyền truy cập trang này.</p><a href='/nhom3-lap-trinh-web/public/'>Quay lại trang chủ</a>");
=======
            die("<h1>403 - Truy cập bị từ chối</h1><p>Bạn không có quyền truy cập trang này.</p><a href='//nhom3-lap-trinh-web/public//public/'>Quay lại trang chủ</a>");
>>>>>>> 71d363ac2e8d1616d7b2e7824bd27445f2beeb2e
        }
    }
}