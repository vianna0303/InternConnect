
<?php

requireRole('cds');

$pageTitle = 'CDS Dashboard';

$roleLabel = 'CDS Officer';

$page = 'dashboard';

$heroColour = 'lavender';

$heroEyebrow = 'SUPPORTING STUDENT SUCCESS';

$heroDescription =
    'Verify organisations and opportunities while monitoring student pre-placement outcomes.';

$pendingOrganisations = $pdo->query(
    "SELECT COUNT(*)
     FROM host_organisations
     WHERE verification_status = 'Pending Verification'"
)->fetchColumn();

$pendingOpportunities = $pdo->query(
    "SELECT COUNT(*)
     FROM opportunities
     WHERE status = 'Pending Verification'"
)->fetchColumn();

$approvedOpportunities = $pdo->query(
    "SELECT COUNT(*)
     FROM opportunities
     WHERE status = 'Approved'"
)->fetchColumn();

$publishedOpportunities = $pdo->query(
    "SELECT COUNT(*)
     FROM opportunities
     WHERE status = 'Published'"
)->fetchColumn();

$allApplications = $applicationModel->allApplications();

$dashboardCounts = applicationCounts(
    $allApplications
);

$dashboardStats = [

    [
        'label' => 'Organisations awaiting verification',
        'value' => $pendingOrganisations
    ],

    [
        'label' => 'Opportunities awaiting verification',
        'value' => $pendingOpportunities
    ],

    [
        'label' => 'Awaiting publication',
        'value' => $approvedOpportunities
    ],

    [
        'label' => 'Published opportunities',
        'value' => $publishedOpportunities
    ],

    [
        'label' => 'Total applications',
        'value' => count($allApplications)
    ],

    [
        'label' => 'Students with an acceptance',
        'value' => $applicationModel
            ->acceptedStudentsCount()
    ]
];

$quickLinks = [

    [
        'page' => 'cds-organisations',
        'title' => 'Organisation Verification',
        'description' => 'Review host organisation submissions.'
    ],

    [
        'page' => 'cds-opportunities',
        'title' => 'Opportunity Verification',
        'description' => 'Review, approve and publish opportunities.'
    ],

    [
        'page' => 'cds-summaries',
        'title' => 'Placement Summaries',
        'description' => 'Monitor application and acceptance outcomes.'
    ]
];

require __DIR__
    . '/../layouts/application-dashboard.php';
