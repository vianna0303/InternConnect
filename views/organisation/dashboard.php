
<?php

requireRole('organisation');

$pageTitle = 'Organisation Dashboard';

$roleLabel = 'Host Organisation';

$page = 'dashboard';

$heroColour = 'peach';

$heroEyebrow = 'DISCOVER FUTURE TALENT';

$heroDescription =
    'Manage attachment opportunities and connect with students preparing for their careers.';

$stmt = $pdo->prepare(
    "SELECT
        h.verification_status,
        COUNT(o.opportunity_id) AS total_opportunities
     FROM host_organisations h
     LEFT JOIN opportunities o
        ON h.organisation_id = o.organisation_id
     WHERE h.user_id = ?
     GROUP BY h.organisation_id,
              h.verification_status"
);

$stmt->execute([$_SESSION['user_id']]);

$organisation = $stmt->fetch();

$receivedApplications =
    $applicationModel->organisationApplications(
        $_SESSION['user_id']
    );

$dashboardCounts = applicationCounts(
    $receivedApplications
);

$dashboardStats = [

    [
        'label' => 'Verification status',
        'value' => $organisation['verification_status']
            ?? 'Draft'
    ],

    [
        'label' => 'My opportunities',
        'value' => $organisation['total_opportunities']
            ?? 0
    ],

    [
        'label' => 'Received applications',
        'value' => count($receivedApplications)
    ],

    [
        'label' => 'Awaiting review',
        'value' => $dashboardCounts['Submitted']
    ]
];

$quickLinks = [

    [
        'page' => 'organisation-profile',
        'title' => 'Organisation Profile',
        'description' => 'Manage your organisation information.'
    ],

    [
        'page' => 'organisation-opportunities',
        'title' => 'My Opportunities',
        'description' => 'Create and manage attachment opportunities.'
    ],

    [
        'page' => 'organisation-applications',
        'title' => 'Manage Applications',
        'description' => 'Review applicants and record decisions.'
    ]
];

require __DIR__
    . '/../layouts/application-dashboard.php';
