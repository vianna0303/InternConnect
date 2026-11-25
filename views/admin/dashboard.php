
<?php

requireRole('admin');

$pageTitle = 'Admin Dashboard';

$roleLabel = 'Administrator';

$page = 'dashboard';

$heroColour = 'rose';

$heroEyebrow = 'SYSTEM ADMINISTRATION';

$heroDescription =
    'Maintain oversight of InternConnect users and overall system activity.';

$totalUsers = $pdo->query(
    "SELECT COUNT(*) FROM users"
)->fetchColumn();

$activeUsers = $pdo->query(
    "SELECT COUNT(*)
     FROM users
     WHERE is_active = 1"
)->fetchColumn();

$cdsAccounts = $pdo->query(
    "SELECT COUNT(*)
     FROM users
     WHERE role = 'cds'"
)->fetchColumn();

$totalStudents = $pdo->query(
    "SELECT COUNT(*)
     FROM users
     WHERE role = 'student'"
)->fetchColumn();

$totalOrganisations = $pdo->query(
    "SELECT COUNT(*)
     FROM users
     WHERE role = 'organisation'"
)->fetchColumn();

$totalApplications = $pdo->query(
    "SELECT COUNT(*) FROM applications"
)->fetchColumn();

$statusRows = $pdo->query(
    "SELECT status, COUNT(*) AS total
     FROM applications
     GROUP BY status"
)->fetchAll();

$dashboardCounts = array_fill_keys(
    applicationStatuses(),
    0
);

foreach ($statusRows as $row) {

    if (isset($dashboardCounts[$row['status']])) {

        $dashboardCounts[$row['status']] =
            (int) $row['total'];
    }
}

$dashboardStats = [

    [
        'label' => 'Total users',
        'value' => $totalUsers
    ],

    [
        'label' => 'Active users',
        'value' => $activeUsers
    ],

    [
        'label' => 'CDS accounts',
        'value' => $cdsAccounts
    ],

    [
        'label' => 'Registered students',
        'value' => $totalStudents
    ],

    [
        'label' => 'Registered organisations',
        'value' => $totalOrganisations
    ],

    [
        'label' => 'Total applications',
        'value' => $totalApplications
    ]
];

$quickLinks = [];

require __DIR__
    . '/../layouts/application-dashboard.php';
