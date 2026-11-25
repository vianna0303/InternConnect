
<?php

// Restrict access to students only
requireRole('student');

$pageTitle = 'Student Dashboard';
$roleLabel = 'Student';

$userId = $_SESSION['user_id'];


// Count available attachment opportunities
$stmt = $pdo->query(
    "SELECT COUNT(*)
     FROM opportunities o
     JOIN host_organisations h
     ON o.organisation_id = h.organisation_id
     WHERE o.status = 'Published'
     AND h.verification_status = 'Verified'
     AND o.application_deadline >= CURDATE()"
);

$opportunityCount = $stmt->fetchColumn();


// Count the student's applications
$stmt = $pdo->prepare(
    "SELECT COUNT(*)
     FROM applications a
     JOIN students s
     ON a.student_id = s.student_id
     WHERE s.user_id = ?"
);

$stmt->execute([$userId]);

$applicationCount = $stmt->fetchColumn();


// Count accepted applications
$stmt = $pdo->prepare(
    "SELECT COUNT(*)
     FROM applications a
     JOIN students s
     ON a.student_id = s.student_id
     WHERE s.user_id = ?
     AND a.status = 'Accepted'"
);

$stmt->execute([$userId]);

$acceptedCount = $stmt->fetchColumn();


// Load shared header and sidebar
require __DIR__ . '/../layouts/header.php';

?>

<!-- Welcome banner -->

<section class="hero sage">

    <span class="eyebrow">
        YOUR CAREER JOURNEY
    </span>

    <h1>Ready for your next chapter?</h1>

    <p>
        Discover industrial attachment opportunities,
        understand your fit and take your first step
        towards your career.
    </p>

</section>


<!-- Dashboard statistics -->

<div class="stats-grid">

    <div class="stat-card">

        <span>Available opportunities</span>

        <h2><?= e($opportunityCount) ?></h2>

    </div>

    <div class="stat-card">

        <span>My applications</span>

        <h2><?= e($applicationCount) ?></h2>

    </div>

    <div class="stat-card">

        <span>Accepted applications</span>

        <h2><?= e($acceptedCount) ?></h2>

    </div>

</div>


<!-- Getting started section -->

<section class="panel">

    <h3>Let's get you started</h3>

    <p class="muted">
        Complete your student profile with your programme,
        skills, availability and preferred location.
        This information will help InternConnect identify
        relevant attachment opportunities.
    </p>

</section>


<!-- Shared footer -->

<?php require __DIR__ . '/../layouts/footer.php'; ?>
