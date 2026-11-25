
<?php

session_start();


// Database connection
require_once __DIR__
    . '/../app/config/database.php';


// Security helpers
require_once __DIR__
    . '/../app/helpers/security.php';


// Models
require_once __DIR__
    . '/../app/models/User.php';

require_once __DIR__
    . '/../app/models/Student.php';

require_once __DIR__
    . '/../app/models/Organisation.php';


// Controllers
require_once __DIR__
    . '/../app/controllers/AuthController.php';

require_once __DIR__
    . '/../app/controllers/ProfileController.php';


// Authentication middleware
require_once __DIR__
    . '/../app/middleware/auth.php';


// Connect to the database
$pdo = Database::connect();


// Initialise models
$userModel = new User($pdo);

$studentModel = new Student($pdo);

$organisationModel = new Organisation($pdo);


// Initialise controllers
$auth = new AuthController($userModel);

$profileController = new ProfileController(
    $studentModel,
    $organisationModel
);


// Determine the requested page
$page = $_GET['page'] ?? 'login';

$error = '';


// Check whether the logged-in account is still active
if (!empty($_SESSION['user_id'])) {

    $account = $userModel->findById(
        $_SESSION['user_id']
    );

    if (!$account || !$account['is_active']) {

        $_SESSION = [];

        session_destroy();

        redirect('login');
    }

    $_SESSION['role'] = $account['role'];

    $_SESSION['name'] = $account['full_name'];
}


// Application routes
switch ($page) {

    // Login page
    case 'login':

        if (!empty($_SESSION['user_id'])) {

            redirect('dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $error = $auth->login();
        }

        require __DIR__
            . '/../views/auth/login.php';

        break;


    // Registration page
    case 'register':

        if (!empty($_SESSION['user_id'])) {

            redirect('dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $error = $auth->register();
        }

        require __DIR__
            . '/../views/auth/register.php';

        break;


    // Role-based dashboards
    case 'dashboard':

        requireLogin();

        $dashboards = [

            'student' =>
                'student/dashboard.php',

            'organisation' =>
                'organisation/dashboard.php',

            'cds' =>
                'cds/dashboard.php',

            'admin' =>
                'admin/dashboard.php'
        ];

        $role = $_SESSION['role'];

        if (!isset($dashboards[$role])) {

            http_response_code(403);

            exit('Invalid user role.');
        }

        require __DIR__
            . '/../views/'
            . $dashboards[$role];

        break;


    // Student profile
    case 'student-profile':

        requireRole('student');

        $profileController->studentProfile();

        break;


    // Organisation profile
    case 'organisation-profile':

        requireRole('organisation');

        $profileController->organisationProfile();

        break;


    // Logout
    case 'logout':

        requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $auth->logout();
        }

        redirect('dashboard');

        break;


    // Unknown page
    default:

        http_response_code(404);

        echo 'Page not found.';
}
