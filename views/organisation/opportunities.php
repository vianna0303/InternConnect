
<?php

requireRole('organisation');

$pageTitle = 'My Opportunities';
$roleLabel = 'Host Organisation';
$page = 'organisation-opportunities';

$verified =
    $organisation['verification_status'] === 'Verified';

require __DIR__ . '/../layouts/header.php';

?>

<section class="hero peach">

    <span class="eyebrow">
        BUILD THE NEXT GENERATION
    </span>

    <h1>Your opportunities.</h1>

    <p>
        Create meaningful industrial attachment
        experiences for future professionals.
    </p>

</section>


<?php if (!empty($_SESSION['success'])): ?>

    <div class="alert success">

        <?= e($_SESSION['success']) ?>

    </div>

    <?php unset($_SESSION['success']); ?>

<?php endif; ?>


<?php if (!$verified): ?>

    <div class="info-note">

        Your organisation must be verified by CDS
        before creating attachment opportunities.

        <a href="index.php?page=organisation-profile">
            View organisation profile
        </a>

    </div>

<?php endif; ?>


<div class="workspace-heading">

    <div>

        <h2>My opportunities</h2>

        <p class="muted">
            <?= count($opportunities) ?>
            opportunity record(s)
        </p>

    </div>

    <?php if ($verified): ?>

        <a class="btn"
           href="index.php?page=opportunity-create">

            + Create opportunity

        </a>

    <?php endif; ?>

</div>


<?php if (empty($opportunities)): ?>

    <section class="panel empty-state">

        <div class="empty-icon">01</div>

        <h3>No opportunities yet.</h3>

        <p class="muted">
            Your attachment opportunities will appear here.
        </p>

    </section>

<?php endif; ?>


<div class="opportunity-grid">

    <?php foreach ($opportunities as $opportunity): ?>

        <article class="opportunity-card">

            <div class="card-heading">

                <div class="opportunity-icon">
                    <img src="assets/images/logo.svg"
                         alt="">
                </div>

                <span class="status-pill <?= e(
                    statusClass($opportunity['status'])
                ) ?>">

                    <?= e($opportunity['status']) ?>

                </span>

            </div>

            <h3><?= e($opportunity['title']) ?></h3>

            <p class="muted">

                <?= e($opportunity['location']) ?>
                &middot;
                <?= e($opportunity['required_programme']) ?>

            </p>

            <div class="skill-tags">

                <?php foreach (
                    $opportunity['skills'] as $skill
                ): ?>

                    <span><?= e($skill) ?></span>

                <?php endforeach; ?>

            </div>

            <p class="deadline">

                Deadline:
                <?= e(formatDate(
                    $opportunity['application_deadline']
                )) ?>

            </p>

            <div class="card-actions">

                <a class="btn btn-outline"
                   href="index.php?page=opportunity-details&id=<?= e($opportunity['opportunity_id']) ?>">

                    View details

                </a>

                <?php if (
                    $verified
                    && in_array(
                        $opportunity['status'],
                        ['Draft', 'Rejected'],
                        true
                    )
                ): ?>

                    <a class="btn"
                       href="index.php?page=opportunity-edit&id=<?= e($opportunity['opportunity_id']) ?>">

                        Edit

                    </a>

                <?php endif; ?>

            </div>

        </article>

    <?php endforeach; ?>

</div>


<?php require __DIR__ . '/../layouts/footer.php'; ?>
