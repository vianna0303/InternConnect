
<?php

requireRole('organisation');

$pageTitle = 'Applicant Details';

$roleLabel = 'Host Organisation';

$page = 'applicant';

require __DIR__ . '/../layouts/header.php';

?>

<a class="back-link"
   href="index.php?page=organisation-applications">

    &larr; Back to applications

</a>

<section class="hero peach">

    <span class="eyebrow">MEET YOUR APPLICANT</span>

    <h1><?= e($application['full_name']) ?></h1>

    <p>

        Applied for <?= e($application['title']) ?>

    </p>

</section>

<?php if (!empty($error)): ?>

    <div class="alert error"><?= e($error) ?></div>

<?php endif; ?>

<?php if (!empty($_SESSION['application_success'])): ?>

    <div class="alert success">

        <?= e($_SESSION['application_success']) ?>

    </div>

    <?php unset($_SESSION['application_success']); ?>

<?php endif; ?>

<div class="application-form-layout">

    <div>

        <section class="panel">

            <h3>Student profile</h3>

            <div class="detail-grid">

                <div>

                    <span>Full name</span>

                    <strong>
                        <?= e($application['full_name']) ?>
                    </strong>

                </div>

                <div>

                    <span>Email address</span>

                    <strong>
                        <?= e($application['email']) ?>
                    </strong>

                </div>

                <div>

                    <span>Registration number</span>

                    <strong>
                        <?= e(
                            $application['registration_number']
                            ?: 'Not provided'
                        ) ?>
                    </strong>

                </div>

                <div>

                    <span>Programme</span>

                    <strong>
                        <?= e(
                            $application['programme']
                            ?: 'Not provided'
                        ) ?>
                    </strong>

                </div>

                <div>

                    <span>Preferred location</span>

                    <strong>
                        <?= e(
                            $application['location']
                            ?: 'Not provided'
                        ) ?>
                    </strong>

                </div>

                <div>

                    <span>Available from</span>

                    <strong>

                        <?= $application['available_from']
                            ? e(date(
                                'M Y',
                                strtotime(
                                    $application['available_from']
                                )
                            ))
                            : 'Not provided' ?>

                    </strong>

                </div>

                <div>

                    <span>Available until</span>

                    <strong>

                        <?= $application['available_to']
                            ? e(date(
                                'M Y',
                                strtotime(
                                    $application['available_to']
                                )
                            ))
                            : 'Not provided' ?>

                    </strong>

                </div>

            </div>

            <p class="muted">
                This information reflects the student's
                current profile.
            </p>

        </section>

        <section class="panel">

            <h3>Student skills</h3>

            <div class="skill-tags">

                <?php foreach ($skills as $skill): ?>

                    <span><?= e($skill) ?></span>

                <?php endforeach; ?>

                <?php if (empty($skills)): ?>

                    <p class="muted">
                        No skills have been recorded.
                    </p>

                <?php endif; ?>

            </div>

        </section>

        <section class="panel">

            <h3>Application message</h3>

            <p class="application-message-text">

                <?= e($application['application_message']) ?>

            </p>

        </section>

    </div>

    <aside class="panel application-decision">

        <h3>Application decision</h3>

        <span class="application-badge
            <?= e(applicationStatusClass(
                $application['status']
            )) ?>">

            <?= e($application['status']) ?>

        </span>

        <dl class="application-facts">

            <dt>Submitted</dt>

            <dd>
                <?= e(applicationDate(
                    $application['submitted_at']
                )) ?>
            </dd>

            <dt>Last updated</dt>

            <dd>
                <?= e(applicationDate(
                    $application['updated_at']
                )) ?>
            </dd>

        </dl>

        <?php if (
            $application['status'] === 'Submitted'
        ): ?>

            <p class="muted">
                Begin reviewing this application before
                recording a final decision.
            </p>

            <form method="POST"
                  action="index.php?page=applicant&id=<?= e(
                      $application['application_id']
                  ) ?>">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= e(csrfToken()) ?>">

                <button class="btn application-action"
                        name="status"
                        value="Under Review"
                        type="submit">

                    Start review

                </button>

            </form>

        <?php elseif (
            $application['status'] === 'Under Review'
        ): ?>

            <p class="muted">
                Select your final decision.
                The student will see the updated status.
            </p>

            <form method="POST"
                  action="index.php?page=applicant&id=<?= e(
                      $application['application_id']
                  ) ?>">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= e(csrfToken()) ?>">

                <button class="btn application-action"
                        name="status"
                        value="Accepted"
                        type="submit"
                        onclick="return confirm('Accept this application? This decision is final.');">

                    Accept application

                </button>

                <button class="btn application-action btn-reject"
                        name="status"
                        value="Rejected"
                        type="submit"
                        onclick="return confirm('Reject this application? This decision is final.');">

                    Reject application

                </button>

            </form>

        <?php else: ?>

            <div class="application-note">

                <strong>Decision recorded</strong>

                <p>
                    This application has received a
                    final decision and cannot be changed.
                </p>

            </div>

        <?php endif; ?>

    </aside>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
