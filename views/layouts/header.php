
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title><?= e($pageTitle) ?> | InternConnect</title>

    <link rel="icon"
          href="assets/images/logo.svg">

    <link rel="stylesheet"
          href="assets/css/style.css">

    <link rel="stylesheet"
          href="assets/css/dashboard.css">

    <link rel="stylesheet"
          href="assets/css/profile.css">

    <link rel="stylesheet"
          href="assets/css/opportunities.css">

    <link rel="stylesheet"
          href="assets/css/matching.css">

    <link rel="stylesheet"
          href="assets/css/applications.css">

          <link rel="stylesheet" href="assets/css/admin.css">

        
</head>

<body>

<div class="dashboard-layout">

    <?php require __DIR__ . '/sidebar.php'; ?>

    <main class="main-content">

        <header class="topbar">

            <div>

                <span class="eyebrow">INTERNCONNECT</span>

                <h3><?= e($pageTitle) ?></h3>

            </div>

            <div class="user-info">

                <div class="avatar">

                    <?= e(mb_strtoupper(
                        mb_substr(
                            $_SESSION['name'],
                            0,
                            1
                        )
                    )) ?>

                </div>

                <div>

                    <strong>

                        <?= e($_SESSION['name']) ?>

                    </strong>

                    <small><?= e($roleLabel) ?></small>

                </div>

            </div>

        </header>
