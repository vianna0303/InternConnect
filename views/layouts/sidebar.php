
<?php

$currentUserRole = $_SESSION['role'];

$navigation = [

    'student' => [

        'student-profile' =>
            'My Profile',

        'student-opportunities' =>
            'Explore Opportunities',

        'student-matches' =>
            'My Matches',

        'student-applications' =>
            'My Applications'
    ],

    'organisation' => [

        'organisation-profile' =>
            'Organisation Profile',

        'organisation-opportunities' =>
            'My Opportunities',

        'organisation-applications' =>
            'Manage Applications'
    ],

    'cds' => [

        'cds-organisations' =>
            'Organisation Verification',

        'cds-opportunities' =>
            'Opportunity Verification',

        'cds-summaries' =>
            'Placement Summaries'
    ],

    'admin' => [

        'admin-users' =>
            'User Accounts',

        'admin-create-cds' =>
            'Create CDS Account'
    ]
];

$activePage = $page;

if (in_array(
    $page,
    ['opportunity-create', 'opportunity-edit'],
    true
)) {

    $activePage = 'organisation-opportunities';
}

if ($page === 'opportunity-details') {

    $detailRoutes = [

        'student' => 'student-opportunities',

        'organisation' => 'organisation-opportunities',

        'cds' => 'cds-opportunities',

        'admin' => 'dashboard'
    ];

    $activePage = $detailRoutes[$currentUserRole]
        ?? 'dashboard';
}

if ($page === 'student-apply') {

    $activePage = 'student-opportunities';
}

if ($page === 'applicant') {

    $activePage = 'organisation-applications';
}

?>

<aside class="sidebar">

    <div class="brand">

        <img src="assets/images/logo.svg"
             alt="InternConnect logo">

        <span>InternConnect</span>

    </div>

    <p class="sidebar-caption">

        FROM CAMPUS TO CAREER

    </p>

    <span class="menu-heading">

        WORKSPACE

    </span>

    <nav>

        <a class="nav-link <?= $activePage === 'dashboard'
            ? 'active'
            : '' ?>"
           href="index.php?page=dashboard">

            Overview

        </a>

        <?php foreach (
            $navigation[$currentUserRole] ?? []
            as $route => $label
        ): ?>

            <a class="nav-link <?= $activePage === $route
                ? 'active'
                : '' ?>"
               href="index.php?page=<?= e($route) ?>">

                <?= e($label) ?>

            </a>

        <?php endforeach; ?>

    </nav>

    <div class="sidebar-bottom">

        <p><?= e($roleLabel) ?> workspace</p>

        <form method="POST"
              action="index.php?page=logout">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrfToken()) ?>">

            <button class="logout-btn"
                    type="submit">

                Sign out

            </button>

        </form>

    </div>

</aside>
