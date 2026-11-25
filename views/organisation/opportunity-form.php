
<?php

requireRole('organisation');

$pageTitle = $editing
    ? 'Edit Opportunity'
    : 'Create Opportunity';

$roleLabel = 'Host Organisation';

$page = $editing
    ? 'opportunity-edit'
    : 'opportunity-create';

$formAction = 'index.php?page=' . $page;

if ($editing) {

    $formAction .= '&id=' . $id;
}

require __DIR__ . '/../layouts/header.php';

?>

<a class="back-link"
   href="index.php?page=organisation-opportunities">

    &larr; Back to my opportunities

</a>


<section class="hero peach">

    <span class="eyebrow">
        CREATE AN EXPERIENCE
    </span>

    <h1>
        <?= $editing
            ? 'Refine your opportunity.'
            : 'Open a new door.' ?>
    </h1>

    <p>
        Tell students about the opportunity
        and the requirements for joining your organisation.
    </p>

</section>


<?php if ($error): ?>

    <div class="alert error">
        <?= e($error) ?>
    </div>

<?php endif; ?>


<form method="POST"
      action="<?= e($formAction) ?>">

    <input type="hidden"
           name="csrf_token"
           value="<?= e(csrfToken()) ?>">


    <!-- Basic opportunity information -->

    <section class="panel profile-panel">

        <div class="section-heading">

            <div class="section-number peach-number">
                01
            </div>

            <div>

                <h3>Opportunity information</h3>

                <p class="muted">
                    Introduce the attachment opportunity.
                </p>

            </div>

        </div>

        <label for="title">Opportunity title *</label>

        <input type="text"
               id="title"
               name="title"
               maxlength="150"
               placeholder="e.g. Software Development Intern"
               value="<?= e($opportunity['title']) ?>"
               required>


        <label for="description">
            Opportunity description *
        </label>

        <textarea id="description"
                  name="description"
                  maxlength="5000"
                  rows="6"
                  placeholder="Describe responsibilities and learning opportunities..."
                  required><?= e($opportunity['description']) ?></textarea>

    </section>


    <!-- Attachment requirements -->

    <section class="panel profile-panel">

        <div class="section-heading">

            <div class="section-number peach-number">
                02
            </div>

            <div>

                <h3>Attachment requirements</h3>

                <p class="muted">
                    Specify the preferred student criteria.
                </p>

            </div>

        </div>


        <div class="form-grid">

            <div>

                <label for="required_programme">
                    Required programme *
                </label>

                <input type="text"
                       id="required_programme"
                       name="required_programme"
                       maxlength="100"
                       placeholder="e.g. BBIT"
                       value="<?= e($opportunity['required_programme']) ?>"
                       required>

            </div>


            <div>

                <label for="location">
                    Attachment location *
                </label>

                <input type="text"
                       id="location"
                       name="location"
                       maxlength="100"
                       placeholder="e.g. Nairobi"
                       value="<?= e($opportunity['location']) ?>"
                       required>

            </div>

        </div>

        <h4>Required skills</h4>

        <p class="muted">
            Select the skills relevant to this opportunity.
        </p>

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

    </section>


    <!-- Attachment dates -->

    <section class="panel profile-panel">

        <div class="section-heading">

            <div class="section-number peach-number">
                03
            </div>

            <div>

                <h3>Important dates</h3>

                <p class="muted">
                    Specify the attachment period and deadline.
                </p>

            </div>

        </div>


        <div class="form-grid">

            <div>

                <label for="start_date">
                    Attachment start date *
                </label>

                <input type="date"
                       id="start_date"
                       name="start_date"
                       value="<?= e($opportunity['start_date']) ?>"
                       required>

            </div>


            <div>

                <label for="end_date">
                    Attachment end date *
                </label>

                <input type="date"
                       id="end_date"
                       name="end_date"
                       value="<?= e($opportunity['end_date']) ?>"
                       required>

            </div>


            <div class="full-width">

                <label for="application_deadline">
                    Application deadline *
                </label>

                <input type="date"
                       id="application_deadline"
                       name="application_deadline"
                       value="<?= e($opportunity['application_deadline']) ?>"
                       required>

            </div>

        </div>

    </section>


    <div class="info-note">

        Opportunities must be verified and published
        by CDS before students can view them.

    </div>


    <div class="form-actions">

        <button type="submit"
                name="action"
                value="save"
                class="btn btn-outline">

            Save as draft

        </button>


        <button type="submit"
                name="action"
                value="submit"
                class="btn"
                onclick="return confirm('Submit this opportunity for CDS verification?');">

            Submit for verification &rarr;

        </button>

    </div>

</form>


<?php require __DIR__ . '/../layouts/footer.php'; ?>
