<?php
require_once __DIR__ . '/../Models/DashboardModel.php';

class DashboardController {
    private $model;

    public function __construct($pdo) {
        $this->model = new DashboardModel($pdo);
    }

    public function index() {
        // Chỉ cho phép admin hoặc editor xem trang thống kê
        Auth::requireRole(['admin', 'editor']);

        $stats = $this->model->getStats();
        $keyword = trim($_GET['q'] ?? '');
        $results = [];

        if ($keyword !== '') {
            $results = $this->model->searchArticles($keyword);
        }

        require __DIR__ . '/../Views/dashboard/index.php';
    }
}