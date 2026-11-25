
<?php

session_start();

date_default_timezone_set('Africa/Nairobi');


// Database configuration

require_once __DIR__
    . '/../app/config/database.php';


// Helpers

require_once __DIR__
    . '/../app/helpers/security.php';

require_once __DIR__
    . '/../app/helpers/opportunities.php';

require_once __DIR__
    . '/../app/helpers/applications.php';


// Models

require_once __DIR__
    . '/../app/models/User.php';

require_once __DIR__
    . '/../app/models/Student.php';

require_once __DIR__
    . '/../app/models/Organisation.php';

require_once __DIR__
    . '/../app/models/Opportunity.php';

require_once __DIR__
    . '/../app/models/Verification.php';

require_once __DIR__
    . '/../app/models/Application.php';

require_once __DIR__
    . '/../app/models/Admin.php';

// Services

require_once __DIR__
    . '/../app/services/MatchingService.php';


// Controllers

require_once __DIR__
    . '/../app/controllers/AuthController.php';

require_once __DIR__
    . '/../app/controllers/ProfileController.php';

require_once __DIR__
    . '/../app/controllers/OpportunityController.php';

require_once __DIR__
    . '/../app/controllers/VerificationController.php';

require_once __DIR__
    . '/../app/controllers/MatchingController.php';

require_once __DIR__
    . '/../app/controllers/ApplicationController.php';

require_once __DIR__
    . '/../app/controllers/AdminController.php';

// Middleware

require_once __DIR__
    . '/../app/middleware/auth.php';


// Database connection

$pdo = Database::connect();

$pdo->exec("SET time_zone = '+03:00'");


// Initialise models

$userModel = new User($pdo);

$studentModel = new Student($pdo);

$organisationModel = new Organisation($pdo);

$opportunityModel = new Opportunity($pdo);

$verificationModel = new Verification($pdo);

$applicationModel = new Application($pdo);

$adminModel = new Admin($pdo);

// Initialise services

$matchingService = new MatchingService($pdo);


// Initialise controllers

$auth = new AuthController($userModel);

$profileController = new ProfileController(
    $studentModel,
    $organisationModel
);

$opportunityController = new OpportunityController(
    $opportunityModel
);

$verificationController = new VerificationController(
    $verificationModel,
    $opportunityModel
);

$matchingController = new MatchingController(
    $matchingService,
    $opportunityModel
);

$applicationController = new ApplicationController(
    $applicationModel
);

$adminController = new AdminController(
    $adminModel
);

// Determine requested page

$page = $_GET['page'] ?? 'login';

if (!is_string($page)) {

    http_response_code(400);

    exit('Invalid page request.');
}

$error = '';


// Confirm logged-in account remains active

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

    // Authentication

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


    // Four role-based dashboards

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

        require __DIR__
            . '/../views/'
            . $dashboards[$role];

        break;


    // Profile management

    case 'student-profile':

        requireRole('student');

        $profileController->studentProfile();

        break;


    case 'organisation-profile':

        requireRole('organisation');

        $profileController->organisationProfile();

        break;


    // Organisation opportunity management

    case 'organisation-opportunities':

        requireRole('organisation');

        $opportunityController->organisationList();

        break;


    case 'opportunity-create':

        requireRole('organisation');

        $opportunityController->form(false);

        break;


    case 'opportunity-edit':

        requireRole('organisation');

        $opportunityController->form(true);

        break;


    // CDS verification

    case 'cds-organisations':

        requireRole('cds');

        $verificationController->organisations();

        break;


    case 'cds-opportunities':

        requireRole('cds');

        $verificationController->opportunities();

        break;


    // Student opportunity discovery

    case 'student-opportunities':

        requireRole('student');

        $opportunityController->studentList();

        break;


    // Explainable matching

    case 'student-matches':

        requireRole('student');

        $matchingController->index();

        break;


    // Shared opportunity details

    case 'opportunity-details':

        requireLogin();

        $opportunityController->details();

        break;


    // Student application submission

    case 'student-apply':

        requireRole('student');

        $applicationController->apply();

        break;


    // Student application tracking

    case 'student-applications':

        requireRole('student');

        $applicationController->studentList();

        break;


    // Organisation application management

    case 'organisation-applications':

        requireRole('organisation');

        $applicationController->organisationList();

        break;


    // Individual applicant review

    case 'applicant':

        requireRole('organisation');

        $applicationController->applicant();

        break;


    // CDS placement summaries

    case 'cds-summaries':

        requireRole('cds');

        $applicationController->summaries();

        break;


    // Logout

    case 'logout':

        requireLogin();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $auth->logout();
        }

        redirect('dashboard');

        break;

    case 'admin-users':
    requireRole('admin');
    $adminController->users();
    break;

case 'admin-create-cds':
    requireRole('admin');
    $adminController->createCds();
    break;

case 'admin-user-status':
    requireRole('admin');
    $adminController->updateStatus();
    break;    

    // Unknown page

    default:

        http_response_code(404);

        echo 'Page not found.';
}
