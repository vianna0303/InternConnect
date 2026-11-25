
<?php

requireRole('cds');

$pageTitle = 'Organisation Verification';
$roleLabel = 'CDS Officer';
$page = 'cds-organisations';

require __DIR__ . '/../layouts/header.php';

?>

<section class="hero lavender">

    <span class="eyebrow">
        CAREER DEVELOPMENT SERVICES
    </span>

    <h1>Verify with confidence.</h1>

    <p>
        Review host organisation details and
        support trustworthy attachment opportunities.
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

        <h2>Organisation requests</h2>

        <p class="muted">
            Review submitted organisation profiles.
        </p>

    </div>

</div>


<?php if (empty($organisations)): ?>

    <section class="panel empty-state">

        <h3>No organisation requests yet.</h3>

        <p class="muted">
            Submitted organisations will appear here.
        </p>

    </section>

<?php endif; ?>


<?php foreach ($organisations as $organisation): ?>

    <section class="panel review-card">

        <div class="card-heading">

            <div>

                <h3>
                    <?= e($organisation['organisation_name']) ?>
                </h3>

                <p class="muted">
                    <?= e($organisation['industry'] ?? '') ?>
                </p>

            </div>

            <span class="status-pill <?= e(
                statusClass(
                    $organisation['verification_status']
                )
            ) ?>">

                <?= e($organisation['verification_status']) ?>

            </span>

        </div>


        <div class="detail-grid">

            <div>
                <span>Location</span>
                <strong>
                    <?= e($organisation['location'] ?? '') ?>
                </strong>
            </div>

            <div>
                <span>Email</span>
                <strong>
                    <?= e($organisation['email']) ?>
                </strong>
            </div>

            <div>
                <span>Phone</span>
                <strong>
                    <?= e($organisation['phone'] ?? '') ?>
                </strong>
            </div>

            <div>
                <span>Website</span>
                <strong>
                    <?= e($organisation['website'] ?: 'Not provided') ?>
                </strong>
            </div>

        </div>


        <h4>About the organisation</h4>

        <p class="description-text">

            <?= e($organisation['description'] ?? '') ?>

        </p>


        <?php if (!$organisation['is_active']): ?>

            <div class="alert error">
                This organisation account is inactive.
            </div>

        <?php elseif (
            $organisation['verification_status']
            === 'Pending Verification'
        ): ?>

            <form method="POST"
                  action="index.php?page=cds-organisations"
                  class="form-actions">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= e(csrfToken()) ?>">

                <input type="hidden"
                       name="id"
                       value="<?= e($organisation['organisation_id']) ?>">

                <button type="submit"
                        name="decision"
                        value="reject"
                        class="btn btn-danger"
                        onclick="return confirm('Reject this organisation?');">

                    Reject

                </button>

                <button type="submit"
                        name="decision"
                        value="approve"
                        class="btn"
                        onclick="return confirm('Verify this organisation?');">

                    Verify organisation

                </button>

            </form>

        <?php endif; ?>

    </section>

<?php endforeach; ?>


<?php require __DIR__ . '/../layouts/footer.php'; ?>
