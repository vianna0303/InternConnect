
<?php

requireRole('cds');

$pageTitle = 'Placement Summaries';

$roleLabel = 'CDS Officer';

$page = 'cds-summaries';

require __DIR__ . '/../layouts/header.php';

?>

<section class="hero lavender">

    <span class="eyebrow">PRE-PLACEMENT INSIGHTS</span>

    <h1>Connecting students to careers.</h1>

    <p>
        Monitor attachment applications and
        acceptance outcomes across host organisations.
    </p>

</section>

<div class="stats-grid">

    <article class="stat-card">

        <span>Total applications</span>

        <h2><?= e($totalApplications) ?></h2>

    </article>

    <article class="stat-card">

        <span>Accepted applications</span>

        <h2><?= e($counts['Accepted']) ?></h2>

    </article>

    <article class="stat-card">

        <span>Students with an acceptance</span>

        <h2><?= e($acceptedStudents) ?></h2>

    </article>

</div>

<div class="application-summary-grid">

    <?php foreach ($counts as $status => $count): ?>

        <article class="application-summary-card
            <?= e(applicationStatusClass($status)) ?>">

            <span><?= e($status) ?></span>

            <strong><?= e($count) ?></strong>

        </article>

    <?php endforeach; ?>

</div>

<section class="panel">

    <h3>Application distribution</h3>

    <?php foreach ($counts as $status => $count): ?>

        <?php

        $percentage = $totalApplications > 0
            ? ($count / $totalApplications) * 100
            : 0;

        ?>

        <div class="application-chart-row">

            <div class="application-chart-label">

                <span><?= e($status) ?></span>

                <strong><?= e($count) ?></strong>

            </div>

            <div class="application-chart-track">

                <div class="application-chart-fill
                    <?= e(applicationStatusClass($status)) ?>"
                     style="width: <?= e(
                         round($percentage, 2)
                     ) ?>%">

                </div>

            </div>

        </div>

    <?php endforeach; ?>

    <p class="muted">
        Acceptance indicates a positive application
        decision, not confirmed attachment commencement.
    </p>

</section>

<section class="panel">

    <h3>Applications by host organisation</h3>

    <div class="application-table-wrapper">

        <table class="application-table">

            <thead>

                <tr>
                    <th>Organisation</th>
                    <th>Total</th>
                    <th>Submitted</th>
                    <th>Under Review</th>
                    <th>Accepted</th>
                    <th>Rejected</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach (
                    $organisationSummary as $item
                ): ?>

                    <tr>

                        <td>
                            <?= e($item['organisation_name']) ?>
                        </td>

                        <td><?= e($item['total']) ?></td>

                        <td><?= e($item['submitted']) ?></td>

                        <td><?= e($item['under_review']) ?></td>

                        <td><?= e($item['accepted']) ?></td>

                        <td><?= e($item['rejected']) ?></td>

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($organisationSummary)): ?>

                    <tr>

                        <td colspan="6">
                            No organisations recorded.
                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

<section class="panel">

    <h3>Application records</h3>

    <div class="application-filters">

        <?php foreach (
            array_merge(['all'], applicationStatuses())
            as $status
        ): ?>

            <a class="application-filter
                <?= $filter === $status
                    ? 'selected'
                    : '' ?>"
               href="index.php?page=cds-summaries&status=<?= e(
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

    <div class="application-table-wrapper">

        <table class="application-table">

            <thead>

                <tr>
                    <th>Student</th>
                    <th>Programme</th>
                    <th>Opportunity</th>
                    <th>Organisation</th>
                    <th>Status</th>
                </tr>

            </thead>

            <tbody>

                <?php foreach (
                    $applications as $application
                ): ?>

                    <tr>

                        <td>
                            <?= e($application['full_name']) ?>
                        </td>

                        <td>
                            <?= e(
                                $application['programme']
                                ?: 'Not provided'
                            ) ?>
                        </td>

                        <td>
                            <?= e($application['title']) ?>
                        </td>

                        <td>
                            <?= e($application['organisation_name']) ?>
                        </td>

                        <td>

                            <span class="application-badge
                                <?= e(applicationStatusClass(
                                    $application['status']
                                )) ?>">

                                <?= e($application['status']) ?>

                            </span>

                        </td>

                    </tr>

                <?php endforeach; ?>

                <?php if (empty($applications)): ?>

                    <tr>

                        <td colspan="5">
                            No applications in this category.
                        </td>

                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
