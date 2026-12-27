<?php
require_once __DIR__ . '/../Models/Notification.php';

class NotificationController
{
    private Notification $notificationModel;
    private string $baseUrl = '/nhom3-lap-trinh-web/public';

    public function __construct()
    {
        global $pdo;
        $this->notificationModel = new Notification($pdo);
    }

    public function index(): void
    {
        Auth::requireLogin();
        $user = Auth::user();
        $notifications = $this->notificationModel->getByUser((int)$user['id']);
        require __DIR__ . '/../Views/notifications/index.php';
    }

    public function markRead(): void
    {
        Auth::requireLogin();
        Auth::verifyCsrf($_POST['csrf_token'] ?? '');

        $user = Auth::user();
        $id = (int)($_POST['id'] ?? 0);
        if ($id > 0) {
            $this->notificationModel->markAsRead($id, (int)$user['id']);
        }

        header('Location: ' . $this->baseUrl . '/notifications');
        exit;
    }

    public function markAllRead(): void
    {
        Auth::requireLogin();
        Auth::verifyCsrf($_POST['csrf_token'] ?? '');

        $user = Auth::user();
        $this->notificationModel->markAllAsRead((int)$user['id']);

        header('Location: ' . $this->baseUrl . '/notifications');
        exit;
    }
}