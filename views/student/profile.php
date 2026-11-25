
<?php

requireRole('student');

$pageTitle = 'My Profile';
$roleLabel = 'Student';

$page = 'student-profile';

require __DIR__ . '/../layouts/header.php';

?>

<!-- Profile welcome banner -->

<section class="hero sage">

    <span class="eyebrow">
        YOUR PROFESSIONAL JOURNEY
    </span>

    <h1>Let's get to know you.</h1>

    <p>
        Build your profile to discover industrial
        attachment opportunities relevant to your
        programme, skills and availability.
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


<!-- Student profile form -->

<form method="POST"
      action="index.php?page=student-profile">

    <input type="hidden"
           name="csrf_token"
           value="<?= e(csrfToken()) ?>">


    <!-- Personal information -->

    <section class="panel profile-panel">

        <div class="section-heading">

            <div class="section-number">01</div>

            <div>

                <h3>Personal information</h3>

                <p class="muted">
                    Your personal and academic details.
                </p>

            </div>

        </div>


        <div class="form-grid">

            <div>

                <label for="full_name">
                    Full name *
                </label>

                <input type="text"
                       id="full_name"
                       name="full_name"
                       maxlength="150"
                       value="<?= e($profile['full_name'] ?? '') ?>"
                       required>

            </div>


            <div>

                <label for="registration_number">
                    Registration number *
                </label>

                <input type="text"
                       id="registration_number"
                       name="registration_number"
                       maxlength="30"
                       placeholder="Enter registration number"
                       value="<?= e($profile['registration_number'] ?? '') ?>"
                       required>

            </div>


            <div>

                <label for="email">
                    Account email
                </label>

                <input type="email"
                       id="email"
                       value="<?= e($profile['email']) ?>"
                       readonly>

                <small class="field-hint">
                    Your registered account email.
                </small>

            </div>


            <div>

                <label for="programme">
                    Programme *
                </label>

                <input type="text"
                       id="programme"
                       name="programme"
                       maxlength="100"
                       placeholder="e.g. BBIT"
                       value="<?= e($profile['programme'] ?? '') ?>"
                       required>

            </div>

        </div>

    </section>


    <!-- Attachment preferences -->

    <section class="panel profile-panel">

        <div class="section-heading">

            <div class="section-number">02</div>

            <div>

                <h3>Attachment preferences</h3>

                <p class="muted">
                    Tell us where and when you are available.
                </p>

            </div>

        </div>


        <div class="form-grid">

            <div class="full-width">

                <label for="location">
                    Preferred attachment location *
                </label>

                <input type="text"
                       id="location"
                       name="location"
                       maxlength="100"
                       placeholder="e.g. Nairobi"
                       value="<?= e($profile['location'] ?? '') ?>"
                       required>

            </div>


            <div>

                <label for="available_from">
                    Available from *
                </label>

                <input type="date"
                       id="available_from"
                       name="available_from"
                       value="<?= e($profile['available_from'] ?? '') ?>"
                       required>

            </div>


            <div>

                <label for="available_to">
                    Available until *
                </label>

                <input type="date"
                       id="available_to"
                       name="available_to"
                       value="<?= e($profile['available_to'] ?? '') ?>"
                       required>

            </div>

        </div>

    </section>


    <!-- Skills -->

    <section class="panel profile-panel">

        <div class="section-heading">

            <div class="section-number">03</div>

            <div>

                <h3>Your skills</h3>

                <p class="muted">
                    Select the skills you currently possess.
                </p>

            </div>

        </div>


        <div class="skills-grid">

            <?php foreach ($allSkills as $skill): ?>

                <label class="skill-option">

                    <input type="checkbox"
                           name="skills[]"
                           value="<?= e($skill['skill_id']) ?>"
                           <?= in_array(
                               (int) $skill['skill_id'],
                               $selectedSkills,
                               true
                           ) ? 'checked' : '' ?>>

                    <span>
                        <?= e($skill['skill_name']) ?>
                    </span>

                </label>

            <?php endforeach; ?>

        </div>


        <div class="info-note">

            Your selected skills will be compared with
            the skills required by attachment opportunities.

        </div>

    </section>


    <!-- Form actions -->

    <div class="form-actions">

        <span class="muted">
            * Required fields
        </span>

        <button type="submit" class="btn">

            Save profile &rarr;

        </button>

    </div>

</form>


<?php require __DIR__ . '/../layouts/footer.php'; ?>
