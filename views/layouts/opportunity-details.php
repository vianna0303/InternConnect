
<?php

requireLogin();

$pageTitle = 'Opportunity Details';
$page = 'opportunity-details';

require __DIR__ . '/header.php';

?>

<a class="back-link"
   href="index.php?page=<?= e($backPage) ?>">

    &larr; Back to opportunities

</a>


<section class="hero <?= $_SESSION['role'] === 'student'
    ? 'sage'
    : 'peach' ?>">

    <span class="eyebrow">
        INDUSTRIAL ATTACHMENT OPPORTUNITY
    </span>

    <h1><?= e($opportunity['title']) ?></h1>

    <p>

        <?= e($opportunity['organisation_name']) ?>
        &middot;
        <?= e($opportunity['location']) ?>

    </p>

</section>


<section class="panel profile-panel">

    <div class="card-heading">

        <h3>Opportunity overview</h3>

        <span class="status-pill <?= e(
            statusClass($opportunity['status'])
        ) ?>">

            <?= e($opportunity['status']) ?>

        </span>

    </div>


    <div class="detail-grid">

        <div>

            <span>Required programme</span>

            <strong>
                <?= e($opportunity['required_programme']) ?>
            </strong>

        </div>


        <div>

            <span>Attachment location</span>

            <strong>
                <?= e($opportunity['location']) ?>
            </strong>

        </div>


        <div>

            <span>Attachment start date</span>

            <strong>
                <?= e(formatDate(
                    $opportunity['start_date']
                )) ?>
            </strong>

        </div>


        <div>

            <span>Attachment end date</span>

            <strong>
                <?= e(formatDate(
                    $opportunity['end_date']
                )) ?>
            </strong>

        </div>


        <div>

            <span>Application deadline</span>

            <strong>
                <?= e(formatDate(
                    $opportunity['application_deadline']
                )) ?>
            </strong>

        </div>

    </div>

</section>


<section class="panel profile-panel">

    <h3>About this opportunity</h3>

    <p class="description-text">

        <?= e($opportunity['description']) ?>

    </p>

</section>


<section class="panel profile-panel">

    <h3>Required skills</h3>

    <div class="skill-tags">

        <?php foreach (
            $opportunity['skills'] as $skill
        ): ?>

            <span><?= e($skill) ?></span>

        <?php endforeach; ?>

        <?php if (empty($opportunity['skills'])): ?>

            <p class="muted">

                No specific skills have been listed.

            </p>

        <?php endif; ?>

    </div>

</section>


<?php if (
    $_SESSION['role'] === 'organisation'
    && in_array(
        $opportunity['status'],
        ['Draft', 'Rejected'],
        true
    )
): ?>

    <div class="form-actions">

        <a class="btn"
           href="index.php?page=opportunity-edit&id=<?= e($opportunity['opportunity_id']) ?>">

            Edit opportunity

        </a>

    </div>

<?php endif; ?>


<?php require __DIR__ . '/footer.php'; ?>
