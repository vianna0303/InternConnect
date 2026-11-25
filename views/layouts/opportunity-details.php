
<?php

requireLogin();

$pageTitle = 'Opportunity Details';

$page = 'opportunity-details';

$isStudent = $_SESSION['role'] === 'student';

$existingApplication = false;

$canApply = false;

if ($isStudent) {

    $detailPdo = Database::connect();

    $detailPdo->exec("SET time_zone = '+03:00'");

    $matchingService = new MatchingService(
        $detailPdo
    );

    $match = $matchingService->matchOne(
        $_SESSION['user_id'],
        $opportunity
    );

    $detailApplicationModel = new Application(
        $detailPdo
    );

    $student = $detailApplicationModel->getStudent(
        $_SESSION['user_id']
    );

    if ($student) {

        $existingApplication =
            $detailApplicationModel->existingApplication(
                $student['student_id'],
                $opportunity['opportunity_id']
            );

        $canApply = !$existingApplication
            && (bool) $detailApplicationModel
                ->getAvailableOpportunity(
                    $opportunity['opportunity_id']
                );
    }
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

<?php if ($isStudent): ?>

    <section class="panel profile-panel">

        <div class="section-heading">

            <div class="section-number">✓</div>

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

<?php if ($isStudent): ?>

    <section class="application-callout">

        <?php if ($existingApplication): ?>

            <div>

                <span class="eyebrow">
                    APPLICATION RECEIVED
                </span>

                <h3>You have already applied.</h3>

                <p>

                    Current status:

                    <span class="application-badge
                        <?= e(applicationStatusClass(
                            $existingApplication['status']
                        )) ?>">

                        <?= e($existingApplication['status']) ?>

                    </span>

                </p>

            </div>

            <a class="btn"
               href="index.php?page=student-applications">

                Track my application

            </a>

        <?php elseif ($canApply): ?>

            <div>

                <span class="eyebrow">
                    YOUR NEXT CHAPTER
                </span>

                <h3>Ready to take the next step?</h3>

                <p>
                    Submit your application directly
                    to the host organisation.
                </p>

            </div>

            <a class="btn"
               href="index.php?page=student-apply&id=<?= e(
                   $opportunity['opportunity_id']
               ) ?>">

                Apply now &rarr;

            </a>

        <?php else: ?>

            <div>

                <h3>Application unavailable</h3>

                <p>
                    This opportunity is not currently
                    accepting applications, or your
                    student profile is unavailable.
                </p>

            </div>

        <?php endif; ?>

    </section>

<?php endif; ?>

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
