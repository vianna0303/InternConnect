
<?php

requireRole('student');

$pageTitle = 'Submit Application';

$roleLabel = 'Student';

$page = 'student-apply';

require __DIR__ . '/../layouts/header.php';

?>

<a class="back-link"
   href="index.php?page=opportunity-details&id=<?= e(
       $opportunity['opportunity_id']
   ) ?>">

    &larr; Back to opportunity

</a>

<section class="hero sage">

    <span class="eyebrow">TAKE THE FIRST STEP</span>

    <h1>Make your next move.</h1>

    <p>
        Tell the host organisation why you are
        interested in this attachment opportunity.
    </p>

</section>

<div class="application-form-layout">

    <section class="panel application-form-panel">

        <h3>Your application</h3>

        <p class="muted">
            Your current student profile will be
            available to the organisation when
            reviewing your application.
        </p>

        <?php if (!empty($error)): ?>

            <div class="alert error">
                <?= e($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST"
              action="index.php?page=student-apply&id=<?= e(
                  $opportunity['opportunity_id']
              ) ?>">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrfToken()) ?>">

            <label for="application_message">
                Application message
            </label>

            <textarea
                id="application_message"
                name="application_message"
                rows="9"
                minlength="20"
                maxlength="2000"
                required
                placeholder="Introduce yourself, explain your interest and describe the skills you can contribute."
            ><?= e($message) ?></textarea>

            <p class="muted">
                20–2,000 characters.
                Keep your message professional and relevant.
            </p>

            <div class="application-note">

                <strong>Before submitting</strong>

                <p>
                    Make sure your student profile is
                    up to date. You can only submit
                    one application per opportunity.
                </p>

                <a href="index.php?page=student-profile">
                    Review my profile
                </a>

            </div>

            <div class="form-actions">

                <a class="btn btn-outline"
                   href="index.php?page=opportunity-details&id=<?= e(
                       $opportunity['opportunity_id']
                   ) ?>">
                    Cancel
                </a>

                <button class="btn" type="submit">
                    Submit application &rarr;
                </button>

            </div>

        </form>

    </section>

    <aside class="panel application-opportunity">

        <img class="application-logo"
             src="assets/images/logo.svg"
             alt="">

        <span class="eyebrow">YOU ARE APPLYING FOR</span>

        <h3><?= e($opportunity['title']) ?></h3>

        <p><?= e($opportunity['organisation_name']) ?></p>

        <dl class="application-facts">

            <dt>Location</dt>

            <dd><?= e($opportunity['location']) ?></dd>

            <dt>Required programme</dt>

            <dd>
                <?= e($opportunity['required_programme']) ?>
            </dd>

            <dt>Attachment period</dt>

            <dd>
                <?= e(formatDate(
                    $opportunity['start_date']
                )) ?>
                –
                <?= e(formatDate(
                    $opportunity['end_date']
                )) ?>
            </dd>

            <dt>Application deadline</dt>

            <dd>
                <?= e(formatDate(
                    $opportunity['application_deadline']
                )) ?>
            </dd>

        </dl>

    </aside>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
