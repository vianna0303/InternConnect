
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?> | InternConnect</title>

    <!-- InternConnect logo -->
    <link rel="icon" href="assets/images/logo.svg">

    <!-- Main stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">

    <!-- Dashboard stylesheet -->
    <link rel="stylesheet" href="assets/css/dashboard.css">

    <!-- Profile stylesheet -->
    <link rel="stylesheet" href="assets/css/profile.css">

</head>

<body>

<div class="dashboard-layout">

    <!-- Shared sidebar -->
    <?php require __DIR__ . '/sidebar.php'; ?>

    <main class="main-content">

        <!-- Dashboard header -->

        <header class="topbar">

            <div>

                <span class="eyebrow">
                    INTERNCONNECT
                </span>

                <h3><?= e($pageTitle) ?></h3>

            </div>


            <!-- Logged-in user information -->

            <div class="user-info">

                <div class="avatar">

                    <?= e(strtoupper(
                        mb_substr($_SESSION['name'], 0, 1)
                    )) ?>

                </div>

                <div>

                    <strong>

                        <?= e($_SESSION['name']) ?>

                    </strong>

                    <small>

                        <?= e($roleLabel) ?>

                    </small>

                </div>

            </div>

        </header>
