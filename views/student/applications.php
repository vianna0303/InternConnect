
<?php

requireRole('student');

$pageTitle = 'My Applications';

$roleLabel = 'Student';

$page = 'student-applications';

require __DIR__ . '/../layouts/header.php';

?>

<section class="hero sage">

    <span class="eyebrow">ONE STEP CLOSER</span>

    <h1>Your applications.</h1>

    <p>
        Keep track of your attachment applications
        and the decisions made by host organisations.
    </p>

</section>

<?php if (!empty($_SESSION['application_success'])): ?>

    <div class="alert success">

        <?= e($_SESSION['application_success']) ?>

    </div>

    <?php unset($_SESSION['application_success']); ?>

<?php endif; ?>

<div class="application-summary-grid">

    <?php foreach ($counts as $status => $count): ?>

        <article class="application-summary-card
            <?= e(applicationStatusClass($status)) ?>">

            <span><?= e($status) ?></span>

            <strong><?= e($count) ?></strong>

        </article>

    <?php endforeach; ?>

</div>

<div class="workspace-heading">

    <div>

        <h2>Track your progress</h2>

        <p class="muted">
            <?= count($applications) ?>
            application(s) displayed
        </p>

    </div>

    <a class="btn btn-outline"
       href="index.php?page=student-opportunities">

        Explore opportunities

    </a>

</div>

<div class="application-filters">

    <?php foreach (
        array_merge(['all'], applicationStatuses())
        as $status
    ): ?>

        <a class="application-filter
            <?= $filter === $status ? 'selected' : '' ?>"
           href="index.php?page=student-applications&status=<?= e(
               rawurlencode($status)
           ) ?>">

            <?= e(
                $status === 'all'
                    ? 'All applications'
                    : $status
            ) ?>

        </a>

    <?php endforeach; ?>

</div>

<?php if (empty($applications)): ?>

    <section class="panel empty-state">

        <img class="application-logo"
             src="assets/images/logo.svg"
             alt="">

        <h3>No applications in this category.</h3>

        <p class="muted">
            Discover opportunities and take the
            next step towards your career.
        </p>

        <a class="btn"
           href="index.php?page=student-opportunities">

            Explore opportunities

        </a>

    </section>

<?php endif; ?>

<div class="application-list">

    <?php foreach ($applications as $application): ?>

        <article class="application-card">

            <div class="application-card-heading">

                <div>

                    <h3><?= e($application['title']) ?></h3>

                    <p class="muted">

                        <?= e($application['organisation_name']) ?>

                        &middot;

                        <?= e($application['location']) ?>

                    </p>

                </div>

                <span class="application-badge
                    <?= e(applicationStatusClass(
                        $application['status']
                    )) ?>">

                    <?= e($application['status']) ?>

                </span>

            </div>

            <?php require __DIR__
                . '/../layouts/application-progress.php'; ?>

            <div class="application-meta">

                <div>

                    <span>Submitted</span>

                    <strong>
                        <?= e(applicationDate(
                            $application['submitted_at']
                        )) ?>
                    </strong>

                </div>

                <div>

                    <span>Last updated</span>

                    <strong>
                        <?= e(applicationDate(
                            $application['updated_at']
                        )) ?>
                    </strong>

                </div>

            </div>

            <details class="application-message">

                <summary>View my application message</summary>

                <p><?= e($application['application_message']) ?></p>

            </details>

            <?php if ($application['status'] === 'Accepted'): ?>

                <div class="application-note">

                    <strong>Congratulations!</strong>

                    <p>
                        The host organisation has accepted
                        your application. Follow its
                        instructions regarding the next steps.
                    </p>

                </div>

            <?php elseif (
                $application['status'] === 'Rejected'
            ): ?>

                <p class="muted">
                    This application was unsuccessful.
                    You can continue exploring other opportunities.
                </p>

            <?php endif; ?>

        </article>

    <?php endforeach; ?>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
