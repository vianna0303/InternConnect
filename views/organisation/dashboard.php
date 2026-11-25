
<?php

// Restrict access to host organisations only
requireRole('organisation');

$pageTitle = 'Organisation Dashboard';
$roleLabel = 'Host Organisation';

$userId = $_SESSION['user_id'];


// Retrieve the organisation's profile
$stmt = $pdo->prepare(
    "SELECT *
     FROM host_organisations
     WHERE user_id = ?"
);

$stmt->execute([$userId]);

$organisation = $stmt->fetch();

$organisationId = $organisation['organisation_id'] ?? 0;

$verificationStatus =
    $organisation['verification_status'] ?? 'Draft';


// Count the organisation's opportunities
$stmt = $pdo->prepare(
    "SELECT COUNT(*)
     FROM opportunities
     WHERE organisation_id = ?"
);

$stmt->execute([$organisationId]);

$opportunityCount = $stmt->fetchColumn();


// Count applications received
$stmt = $pdo->prepare(
    "SELECT COUNT(*)
     FROM applications a
     JOIN opportunities o
     ON a.opportunity_id = o.opportunity_id
     WHERE o.organisation_id = ?"
);

$stmt->execute([$organisationId]);

$applicationCount = $stmt->fetchColumn();


// Load shared header and sidebar
require __DIR__ . '/../layouts/header.php';

?>

<!-- Welcome banner -->

<section class="hero peach">

    <span class="eyebrow">
        BUILD THE NEXT GENERATION
    </span>

    <h1>Connect with tomorrow's talent.</h1>

    <p>
        Manage your industrial attachment opportunities,
        connect with talented students and support
        the next generation of professionals.
    </p>

</section>


<!-- Dashboard statistics -->

<div class="stats-grid">

    <div class="stat-card">

        <span>My opportunities</span>

        <h2><?= e($opportunityCount) ?></h2>

    </div>

    <div class="stat-card">

        <span>Applications received</span>

        <h2><?= e($applicationCount) ?></h2>

    </div>

    <div class="stat-card">

        <span>Verification status</span>

        <h3><?= e($verificationStatus) ?></h3>

    </div>

</div>


<!-- Organisation verification information -->

<section class="panel">

    <h3>Organisation verification</h3>

    <?php if ($verificationStatus === 'Verified'): ?>

        <div class="alert success">

            Your organisation has been verified by
            Career Development Services.

        </div>

    <?php elseif ($verificationStatus === 'Pending Verification'): ?>

        <p class="muted">

            Your organisation details have been submitted
            and are awaiting review by Career Development
            Services.

        </p>

    <?php elseif ($verificationStatus === 'Rejected'): ?>

        <div class="alert error">

            Your organisation verification was unsuccessful.
            Review your organisation details before
            submitting again.

        </div>

    <?php else: ?>

        <p class="muted">

            Complete your organisation profile and submit
            your details for verification by Career
            Development Services.

        </p>

    <?php endif; ?>

</section>


<!-- Shared footer -->

<?php require __DIR__ . '/../layouts/footer.php'; ?>
