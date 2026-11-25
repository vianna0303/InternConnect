
<?php

requireRole('organisation');

$pageTitle = 'Organisation Profile';
$roleLabel = 'Host Organisation';

$page = 'organisation-profile';

$status = $profile['verification_status'];

$statusClasses = [
    'Draft' => 'status-draft',
    'Pending Verification' => 'status-pending',
    'Verified' => 'status-verified',
    'Rejected' => 'status-rejected'
];

$statusClass = $statusClasses[$status]
    ?? 'status-draft';

require __DIR__ . '/../layouts/header.php';

?>

<!-- Welcome banner -->

<section class="hero peach">

    <span class="eyebrow">
        YOUR ORGANISATION
    </span>

    <h1>Build your presence.</h1>

    <p>
        Introduce your organisation to the next
        generation of professionals.
    </p>

</section>


<!-- Feedback messages -->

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


<!-- Verification status -->

<section class="panel profile-panel">

    <div class="verification-heading">

        <h3>Verification status</h3>

        <span class="status-pill <?= e($statusClass) ?>">

            <?= e($status) ?>

        </span>

    </div>


    <?php if ($status === 'Verified'): ?>

        <div class="alert success">

            Your organisation has been verified by
            Career Development Services.

        </div>

        <p class="muted">

            Verified organisation details are currently
            read-only to preserve verified information.

        </p>

    <?php elseif ($status === 'Pending Verification'): ?>

        <div class="info-note">

            Your organisation has been submitted
            for verification. Your details cannot
            be edited while awaiting CDS review.

        </div>

    <?php elseif ($status === 'Rejected'): ?>

        <div class="alert error">

            Your organisation verification was unsuccessful.
            Review your details and submit again.

        </div>

    <?php else: ?>

        <p class="muted">

            Complete your organisation details and
            submit your profile for CDS verification.

        </p>

    <?php endif; ?>

</section>


<!-- Organisation profile form -->

<form method="POST"
      action="index.php?page=organisation-profile">

    <input type="hidden"
           name="csrf_token"
           value="<?= e(csrfToken()) ?>">


    <!-- Organisation details -->

    <section class="panel profile-panel">

        <div class="section-heading">

            <div class="section-number peach-number">
                01
            </div>

            <div>

                <h3>Organisation information</h3>

                <p class="muted">
                    Tell us about your organisation.
                </p>

            </div>

        </div>


        <fieldset <?= !$editable ? 'disabled' : '' ?>>

            <div class="form-grid">

                <div>

                    <label for="organisation_name">
                        Organisation name *
                    </label>

                    <input type="text"
                           id="organisation_name"
                           name="organisation_name"
                           maxlength="150"
                           value="<?= e($profile['organisation_name'] ?? '') ?>"
                           required>

                </div>


                <div>

                    <label for="industry">
                        Industry *
                    </label>

                    <input type="text"
                           id="industry"
                           name="industry"
                           maxlength="100"
                           placeholder="e.g. Information Technology"
                           value="<?= e($profile['industry'] ?? '') ?>">

                </div>


                <div>

                    <label for="location">
                        Organisation location *
                    </label>

                    <input type="text"
                           id="location"
                           name="location"
                           maxlength="100"
                           placeholder="e.g. Nairobi"
                           value="<?= e($profile['location'] ?? '') ?>">

                </div>


                <div>

                    <label for="phone">
                        Phone number *
                    </label>

                    <input type="tel"
                           id="phone"
                           name="phone"
                           maxlength="30"
                           placeholder="+254..."
                           value="<?= e($profile['phone'] ?? '') ?>">

                </div>


                <div>

                    <label for="website">
                        Website (optional)
                    </label>

                    <input type="url"
                           id="website"
                           name="website"
                           maxlength="255"
                           placeholder="https://example.com"
                           value="<?= e($profile['website'] ?? '') ?>">

                </div>


                <div>

                    <label for="email">
                        Account email
                    </label>

                    <input type="email"
                           id="email"
                           value="<?= e($profile['email']) ?>"
                           readonly>

                </div>

            </div>

        </fieldset>

    </section>


    <!-- Organisation description -->

    <section class="panel profile-panel">

        <div class="section-heading">

            <div class="section-number peach-number">
                02
            </div>

            <div>

                <h3>About your organisation</h3>

                <p class="muted">
                    Provide a brief description of your
                    organisation and its activities.
                </p>

            </div>

        </div>


        <fieldset <?= !$editable ? 'disabled' : '' ?>>

            <label for="description">
                Organisation description *
            </label>

            <textarea id="description"
                      name="description"
                      rows="5"
                      maxlength="3000"
                      placeholder="Tell us about your organisation..."><?= e($profile['description'] ?? '') ?></textarea>

        </fieldset>

    </section>


    <?php if ($editable): ?>

        <div class="info-note">

            You may save an incomplete profile as a draft.
            Complete all fields marked with an asterisk
            before submitting for verification.

        </div>


        <div class="form-actions">

            <button type="submit"
                    name="action"
                    value="save"
                    class="btn btn-outline">

                Save profile

            </button>


            <button type="submit"
                    name="action"
                    value="submit"
                    class="btn"
                    onclick="return confirm('Submit your organisation for CDS verification? You will not be able to edit your profile while it is under review.');">

                Submit for verification &rarr;

            </button>

        </div>

    <?php endif; ?>

</form>


<?php require __DIR__ . '/../layouts/footer.php'; ?>
