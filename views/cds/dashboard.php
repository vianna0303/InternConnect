
<?php

// Restrict access to CDS Officers only
requireRole('cds');

$pageTitle = 'CDS Dashboard';
$roleLabel = 'CDS Officer';


// Count organisations awaiting verification
$stmt = $pdo->query(
    "SELECT COUNT(*)
     FROM host_organisations
     WHERE verification_status = 'Pending Verification'"
);

$pendingOrganisations = $stmt->fetchColumn();


// Count opportunities awaiting verification
$stmt = $pdo->query(
    "SELECT COUNT(*)
     FROM opportunities
     WHERE status = 'Pending Verification'"
);

$pendingOpportunities = $stmt->fetchColumn();


// Count approved opportunities awaiting publication
$stmt = $pdo->query(
    "SELECT COUNT(*)
     FROM opportunities
     WHERE status = 'Approved'"
);

$approvedOpportunities = $stmt->fetchColumn();


// Count published opportunities
$stmt = $pdo->query(
    "SELECT COUNT(*)
     FROM opportunities
     WHERE status = 'Published'"
);

$publishedOpportunities = $stmt->fetchColumn();


// Count registered students
$stmt = $pdo->query(
    "SELECT COUNT(*)
     FROM users
     WHERE role = 'student'"
);

$studentCount = $stmt->fetchColumn();


// Count all applications
$stmt = $pdo->query(
    "SELECT COUNT(*)
     FROM applications"
);

$applicationCount = $stmt->fetchColumn();


// Load shared header and sidebar
require __DIR__ . '/../layouts/header.php';

?>

<!-- Welcome banner -->

<section class="hero lavender">

    <span class="eyebrow">
        CAREER DEVELOPMENT SERVICES
    </span>

    <h1>Supporting student success.</h1>

    <p>
        Review host organisations, verify industrial
        attachment opportunities and monitor student
        pre-placement activities.
    </p>

</section>


<!-- Verification statistics -->

<div class="stats-grid">

    <div class="stat-card">

        <span>Pending organisations</span>

        <h2><?= e($pendingOrganisations) ?></h2>

    </div>

    <div class="stat-card">

        <span>Pending opportunities</span>

        <h2><?= e($pendingOpportunities) ?></h2>

    </div>

    <div class="stat-card">

        <span>Awaiting publication</span>

        <h2><?= e($approvedOpportunities) ?></h2>

    </div>

    <div class="stat-card">

        <span>Published opportunities</span>

        <h2><?= e($publishedOpportunities) ?></h2>

    </div>

</div>


<!-- Pre-placement overview -->

<section class="panel">

    <h3>Pre-placement overview</h3>

    <p class="muted">

        Monitor student participation and
        industrial attachment applications.

    </p>

    <div class="stats-grid">

        <div class="stat-card">

            <span>Registered students</span>

            <h2><?= e($studentCount) ?></h2>

        </div>

        <div class="stat-card">

            <span>Total applications</span>

            <h2><?= e($applicationCount) ?></h2>

        </div>

    </div>

</section>


<!-- Verification information -->

<section class="panel">

    <h3>Verification workspace</h3>

    <p class="muted">

        Review submitted organisation and opportunity
        details before making verification decisions.
        Approved opportunities must be published before
        becoming visible to students.

    </p>

</section>


<!-- Shared footer -->

<?php require __DIR__ . '/../layouts/footer.php'; ?>
