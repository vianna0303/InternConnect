
<?php

requireLogin();

$pageTitle = 'Opportunity Details';

$page = 'opportunity-details';

$isStudent = $_SESSION['role'] === 'student';


// Calculate matching results only for students.

if ($isStudent) {

    $matchingService = new MatchingService(
        Database::connect()
    );

    $match = $matchingService->matchOne(
        $_SESSION['user_id'],
        $opportunity
    );
}

require __DIR__ . '/header.php';

?>

<a class="back-link"
   href="index.php?page=<?= e($backPage) ?>">

    &larr; Back to opportunities

</a>


<section class="hero <?= $isStudent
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


<!-- Opportunity overview -->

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


<!-- Personalised student matching explanation -->

<?php if ($isStudent): ?>

    <section class="panel profile-panel">

        <div class="section-heading">

            <div class="section-number">

                ✓

            </div>

            <div>

                <h3>Your personalised match</h3>

                <p class="muted">

                    See how this opportunity aligns
                    with your student profile.

                </p>

            </div>

        </div>


        <?php require __DIR__
            . '/match-explanation.php'; ?>


        <div class="form-actions">

            <a class="btn btn-outline"
               href="index.php?page=student-profile">

                Update my profile

            </a>

            <a class="btn"
               href="index.php?page=student-matches">

                View all my matches

            </a>

        </div>

    </section>

<?php endif; ?>


<!-- Opportunity description -->

<section class="panel profile-panel">

    <h3>About this opportunity</h3>

    <p class="description-text">

        <?= e($opportunity['description']) ?>

    </p>

</section>


<!-- Required skills -->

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


<!-- Organisation editing -->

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
           href="index.php?page=opportunity-edit&id=<?= e(
               $opportunity['opportunity_id']
           ) ?>">

            Edit opportunity

        </a>

    </div>

<?php endif; ?>


<?php require __DIR__ . '/footer.php'; ?>
