
<?php

requireRole('organisation');

$pageTitle = 'Manage Applications';

$roleLabel = 'Host Organisation';

$page = 'organisation-applications';

require __DIR__ . '/../layouts/header.php';

?>

<section class="hero peach">

    <span class="eyebrow">DISCOVER FUTURE TALENT</span>

    <h1>Meet your applicants.</h1>

    <p>
        Review student applications and identify
        suitable candidates for your attachment
        opportunities.
    </p>

</section>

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

        <h2>Received applications</h2>

        <p class="muted">
            <?= count($applications) ?>
            application(s) displayed
        </p>

    </div>

</div>

<div class="application-filters">

    <?php foreach (
        array_merge(['all'], applicationStatuses())
        as $status
    ): ?>

        <a class="application-filter
            <?= $filter === $status ? 'selected' : '' ?>"
           href="index.php?page=organisation-applications&status=<?= e(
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

        <h3>No applications in this category.</h3>

        <p class="muted">
            Applications submitted to your opportunities
            will appear here.
        </p>

    </section>

<?php else: ?>

    <section class="panel">

        <div class="application-table-wrapper">

            <table class="application-table">

                <thead>

                    <tr>
                        <th>Applicant</th>
                        <th>Opportunity</th>
                        <th>Submitted</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach (
                        $applications as $application
                    ): ?>

                        <tr>

                            <td>

                                <strong>
                                    <?= e($application['full_name']) ?>
                                </strong>

                                <small>
                                    <?= e(
                                        $application['programme']
                                        ?: 'Programme not provided'
                                    ) ?>
                                </small>

                            </td>

                            <td><?= e($application['title']) ?></td>

                            <td>

                                <?= e(formatDate(
                                    $application['submitted_at']
                                )) ?>

                            </td>

                            <td>

                                <span class="application-badge
                                    <?= e(applicationStatusClass(
                                        $application['status']
                                    )) ?>">

                                    <?= e($application['status']) ?>

                                </span>

                            </td>

                            <td>

                                <a class="btn btn-small"
                                   href="index.php?page=applicant&id=<?= e(
                                       $application['application_id']
                                   ) ?>">

                                    View applicant

                                </a>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </section>

<?php endif; ?>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
