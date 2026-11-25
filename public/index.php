
<?php

session_start();

require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/helpers/security.php';
require_once __DIR__ . '/../app/models/User.php';
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/middleware/auth.php';

$pdo = Database::connect();

$userModel = new User($pdo);
$auth = new AuthController($userModel);

$page = $_GET['page'] ?? 'login';
$error = '';

if (!empty($_SESSION['user_id'])) {
    $account = $userModel->findById($_SESSION['user_id']);

    if (!$account || !$account['is_active']) {
        $_SESSION = [];
        session_destroy();
        redirect('login');
    }

    $_SESSION['role'] = $account['role'];
    $_SESSION['name'] = $account['full_name'];
}

switch ($page) {

    case 'login':
        if (!empty($_SESSION['user_id'])) {
            redirect('dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $error = $auth->login();
        }

        require __DIR__ . '/../views/auth/login.php';
        break;

    case 'register':
        if (!empty($_SESSION['user_id'])) {
            redirect('dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $error = $auth->register();
        }

        require __DIR__ . '/../views/auth/register.php';
        break;

    case 'dashboard':
        requireLogin();

        $dashboards = [
            'student' => 'student/dashboard.php',
            'organisation' => 'organisation/dashboard.php',
            'cds' => 'cds/dashboard.php',
            'admin' => 'admin/dashboard.php'
        ];

        $role = $_SESSION['role'];

        if (!isset($dashboards[$role])) {
            http_response_code(403);
            exit('Invalid user role.');
        }

        require __DIR__ . '/../views/' . $dashboards[$role];
        break;

    case 'logout':
        requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $auth->logout();
        }

        redirect('dashboard');
        break;

    default:
        http_response_code(404);
        echo 'Page not found.';
}
