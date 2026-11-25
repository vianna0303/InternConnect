
<?php

// Restrict access to administrators only
requireRole('admin');

$pageTitle = 'Admin Dashboard';
$roleLabel = 'Administrator';


// Count all registered users
$stmt = $pdo->query(
    "SELECT COUNT(*)
     FROM users"
);

$totalUsers = $stmt->fetchColumn();


// Count active accounts
$stmt = $pdo->query(
    "SELECT COUNT(*)
     FROM users
     WHERE is_active = 1"
);

$activeUsers = $stmt->fetchColumn();


// Count inactive accounts
$stmt = $pdo->query(
    "SELECT COUNT(*)
     FROM users
     WHERE is_active = 0"
);

$inactiveUsers = $stmt->fetchColumn();


// Count users according to their roles
$stmt = $pdo->query(
    "SELECT role, COUNT(*) AS total
     FROM users
     GROUP BY role"
);

$roleCounts = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);


// Load shared header and sidebar
require __DIR__ . '/../layouts/header.php';

?>

<!-- Welcome banner -->

<section class="hero rose">

    <span class="eyebrow">
        SYSTEM ADMINISTRATION
    </span>

    <h1>Keeping InternConnect connected.</h1>

    <p>
        Manage user accounts, authorised access
        and the administration of the InternConnect
        platform.
    </p>

</section>


<!-- Account statistics -->

<div class="stats-grid">

    <div class="stat-card">

        <span>Total users</span>

        <h2><?= e($totalUsers) ?></h2>

    </div>

    <div class="stat-card">

        <span>Active accounts</span>

        <h2><?= e($activeUsers) ?></h2>

    </div>

    <div class="stat-card">

        <span>Inactive accounts</span>

        <h2><?= e($inactiveUsers) ?></h2>

    </div>

</div>


<!-- User account overview -->

<section class="panel">

    <h3>User account overview</h3>

    <p class="muted">

        Distribution of registered accounts
        according to their system roles.

    </p>

    <div class="stats-grid">

        <div class="stat-card">

            <span>Students</span>

            <h2>
                <?= e($roleCounts['student'] ?? 0) ?>
            </h2>

        </div>

        <div class="stat-card">

            <span>Host Organisations</span>

            <h2>
                <?= e($roleCounts['organisation'] ?? 0) ?>
            </h2>

        </div>

        <div class="stat-card">

            <span>CDS Officers</span>

            <h2>
                <?= e($roleCounts['cds'] ?? 0) ?>
            </h2>

        </div>

        <div class="stat-card">

            <span>Administrators</span>

            <h2>
                <?= e($roleCounts['admin'] ?? 0) ?>
            </h2>

        </div>

    </div>

</section>


<!-- Account management information -->

<section class="panel">

    <h3>Account management</h3>

    <p class="muted">

        Manage user account access, activate or deactivate
        accounts and create authorised Career Development
        Services accounts.

    </p>

</section>


<!-- Shared footer -->

<?php require __DIR__ . '/../layouts/footer.php'; ?>
