
<?php

requireRole('student');

$pageTitle = 'Student Dashboard';

$roleLabel = 'Student';

$page = 'dashboard';

$heroColour = 'sage';

$heroEyebrow = 'YOUR FUTURE STARTS HERE';

$heroDescription =
    'Discover opportunities, explore your matches and track your attachment applications.';

$availableOpportunities = count(
    $opportunityModel->searchPublished()
);

$studentApplications =
    $applicationModel->studentApplications(
        $_SESSION['user_id']
    );

$dashboardCounts = applicationCounts(
    $studentApplications
);

$dashboardStats = [

    [
        'label' => 'Available opportunities',
        'value' => $availableOpportunities
    ],

    [
        'label' => 'My applications',
        'value' => count($studentApplications)
    ],

    [
        'label' => 'Under review',
        'value' => $dashboardCounts['Under Review']
    ],

    [
        'label' => 'Accepted applications',
        'value' => $dashboardCounts['Accepted']
    ]
];

$quickLinks = [

    [
        'page' => 'student-profile',
        'title' => 'My Profile',
        'description' => 'Keep your student information up to date.'
    ],

    [
        'page' => 'student-opportunities',
        'title' => 'Explore Opportunities',
        'description' => 'Discover available attachment opportunities.'
    ],

    [
        'page' => 'student-matches',
        'title' => 'My Matches',
        'description' => 'Understand how opportunities match your profile.'
    ],

    [
        'page' => 'student-applications',
        'title' => 'My Applications',
        'description' => 'Track your applications and decisions.'
    ]
];

require __DIR__
    . '/../layouts/application-dashboard.php';
