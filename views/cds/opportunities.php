
<?php

requireRole('cds');

$pageTitle = 'Opportunity Verification';
$roleLabel = 'CDS Officer';
$page = 'cds-opportunities';

require __DIR__ . '/../layouts/header.php';

?>

<section class="hero lavender">

    <span class="eyebrow">
        QUALITY OPPORTUNITIES
    </span>

    <h1>Open the right doors.</h1>

    <p>
        Verify and publish industrial attachment
        opportunities for students.
    </p>

</section>


<?php if ($error): ?>

    <div class="alert error">
        <?= e($error) ?>
    </div>

<?php endif; ?>


<?php if (!empty($_SESSION['success'])): ?>

    <div class="alert success">
        <?= e($_SESSION['success']) ?>
    </div>

    <?php unset($_SESSION['success']); ?>

<?php endif; ?>


<div class="workspace-heading">

    <div>

        <h2>Opportunity requests</h2>

        <p class="muted">
            Review, approve and publish opportunities.
        </p>

    </div>

</div>


<?php if (empty($opportunities)): ?>

    <section class="panel empty-state">

        <h3>No opportunity requests yet.</h3>

        <p class="muted">
            Submitted opportunities will appear here.
        </p>

    </section>

<?php endif; ?>


<?php foreach ($opportunities as $opportunity): ?>

    <section class="panel review-card">

        <div class="card-heading">

            <div>

                <h3>
                    <?= e($opportunity['title']) ?>
                </h3>

                <p class="muted">

                    <?= e($opportunity['organisation_name']) ?>

                </p>

            </div>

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

                <span>Location</span>

                <strong>
                    <?= e($opportunity['location']) ?>
                </strong>

            </div>


            <div>

                <span>Start date</span>

                <strong>
                    <?= e(formatDate(
                        $opportunity['start_date']
                    )) ?>
                </strong>

            </div>


            <div>

                <span>End date</span>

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


            <div>

                <span>Organisation verification</span>

                <strong>
                    <?= e($opportunity['verification_status']) ?>
                </strong>

            </div>

        </div>


        <h4>Opportunity description</h4>

        <p class="description-text">

            <?= e($opportunity['description']) ?>

        </p>


        <h4>Required skills</h4>

        <div class="skill-tags">

            <?php foreach (
                $opportunity['skills'] as $skill
            ): ?>

                <span><?= e($skill) ?></span>

            <?php endforeach; ?>

            <?php if (empty($opportunity['skills'])): ?>

                <p class="muted">
                    No specific skills listed.
                </p>

            <?php endif; ?>

        </div>


        <?php if (
            !$opportunity['is_active']
            || $opportunity['verification_status']
                !== 'Verified'
        ): ?>

            <div class="alert error">

                The organisation is inactive or unverified.

            </div>

        <?php else: ?>

            <?php if (in_array(
                $opportunity['status'],
                ['Pending Verification', 'Approved'],
                true
            )): ?>

                <form method="POST"
                      action="index.php?page=cds-opportunities"
                      class="form-actions">

                    <input type="hidden"
                           name="csrf_token"
                           value="<?= e(csrfToken()) ?>">

                    <input type="hidden"
                           name="id"
                           value="<?= e($opportunity['opportunity_id']) ?>">

                    <?php if (
                        $opportunity['status']
                        === 'Pending Verification'
                    ): ?>

                        <button type="submit"
                                name="decision"
                                value="reject"
                                class="btn btn-danger"
                                onclick="return confirm('Reject this opportunity?');">

                            Reject

                        </button>

                        <button type="submit"
                                name="decision"
                                value="approve"
                                class="btn"
                                onclick="return confirm('Approve this opportunity?');">

                            Approve opportunity

                        </button>

                    <?php elseif (
                        $opportunity['status']
                        === 'Approved'
                    ): ?>

                        <button type="submit"
                                name="decision"
                                value="publish"
                                class="btn"
                                onclick="return confirm('Publish this opportunity for students?');">

                            Publish opportunity

                        </button>

                    <?php endif; ?>

                </form>

            <?php endif; ?>

        <?php endif; ?>

    </section>

<?php endforeach; ?>


<?php require __DIR__ . '/../layouts/footer.php'; ?>
