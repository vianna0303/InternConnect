
<?php

requireRole('student');

$pageTitle = 'My Matches';

$roleLabel = 'Student';

$page = 'student-matches';

require __DIR__ . '/../layouts/header.php';

?>

<section class="hero sage">

    <span class="eyebrow">

        YOUR FUTURE STARTS HERE

    </span>

    <h1>Made for your next step.</h1>

    <p>

        Discover opportunities that align with
        your programme, skills, availability
        and preferred location.

    </p>

</section>


<!-- Incomplete profile notification -->

<?php if (!empty($missingFields)): ?>

    <div class="info-note match-profile-note">

        <div>

            <strong>Complete your matching profile.</strong>

            <p>

                Add your
                <?= e(implode(', ', $missingFields)) ?>
                to receive more informative
                matching explanations.

            </p>

        </div>

        <a class="btn btn-outline"
           href="index.php?page=student-profile">

            Update profile

        </a>

    </div>

<?php endif; ?>


<!-- Match classification overview -->

<div class="match-summary-grid">

    <article class="match-summary-card summary-full">

        <span class="summary-label">

            FULL MATCHES

        </span>

        <strong>

            <?= e($counts['Full Match']) ?>

        </strong>

        <p>All four criteria are satisfied.</p>

    </article>


    <article class="match-summary-card summary-partial">

        <span class="summary-label">

            PARTIAL MATCHES

        </span>

        <strong>

            <?= e($counts['Partial Match']) ?>

        </strong>

        <p>Some criteria are satisfied.</p>

    </article>


    <article class="match-summary-card summary-none">

        <span class="summary-label">

            NO CONFIRMED MATCH

        </span>

        <strong>

            <?= e($counts['No Confirmed Match']) ?>

        </strong>

        <p>No criteria are confirmed as met.</p>

    </article>

</div>


<!-- Matching information -->

<section class="panel match-information">

    <h3>How your matches work</h3>

    <p class="muted">

        InternConnect compares your student profile
        with the requirements of verified and
        published attachment opportunities.

        Your results update when your profile
        or available opportunities change.

    </p>

    <div class="match-criteria-tags">

        <span>Programme</span>

        <span>Skills</span>

        <span>Availability</span>

        <span>Location</span>

    </div>

</section>


<!-- Filter heading -->

<div class="workspace-heading">

    <div>

        <h2>Your personalised opportunities</h2>

        <p class="muted">

            <?= count($matches) ?>
            opportunity record(s) displayed

        </p>

    </div>

    <a class="btn btn-outline"
       href="index.php?page=student-opportunities">

        Explore all opportunities

    </a>

</div>


<!-- Classification filters -->

<div class="match-filters">

    <?php

    $filterOptions = [
        'all' => 'All opportunities',

        'Full Match' => 'Full matches',

        'Partial Match' => 'Partial matches',

        'No Confirmed Match' => 'No confirmed match'
    ];

    ?>

    <?php foreach (
        $filterOptions as $value => $label
    ): ?>

        <a class="match-filter <?= $filter === $value
            ? 'selected'
            : '' ?>"
           href="index.php?page=student-matches&match=<?= e(
               rawurlencode($value)
           ) ?>"
           <?= $filter === $value
               ? 'aria-current="page"'
               : '' ?>>

            <?= e($label) ?>

        </a>

    <?php endforeach; ?>

</div>


<!-- Empty matching results -->

<?php if (empty($matches)): ?>

    <section class="panel empty-state">

        <div class="empty-icon">

            <img src="assets/images/logo.svg"
                 alt="">

        </div>

        <h3>No opportunities in this category.</h3>

        <p class="muted">

            Try selecting another matching category
            or updating your student profile.

        </p>

        <a class="btn"
           href="index.php?page=student-matches">

            View all matches

        </a>

    </section>

<?php endif; ?>


<!-- Matching opportunity cards -->

<div class="matching-grid">

    <?php foreach ($matches as $opportunity): ?>

        <?php $match = $opportunity['match']; ?>

        <article class="matching-card">

            <div class="matching-card-top">

                <div class="opportunity-icon">

                    <img src="assets/images/logo.svg"
                         alt="">

                </div>

                <div class="matching-card-title">

                    <h3>

                        <?= e($opportunity['title']) ?>

                    </h3>

                    <p class="organisation-name">

                        <?= e(
                            $opportunity['organisation_name']
                        ) ?>

                    </p>

                    <p class="muted">

                        <?= e($opportunity['location']) ?>

                        &middot;

                        <?= e(
                            $opportunity['required_programme']
                        ) ?>

                    </p>

                </div>

            </div>


            <div class="skill-tags">

                <?php foreach (
                    $opportunity['skills'] as $skill
                ): ?>

                    <span><?= e($skill) ?></span>

                <?php endforeach; ?>

            </div>


            <?php require __DIR__
                . '/../layouts/match-explanation.php'; ?>


            <div class="matching-card-bottom">

                <p class="muted">

                    Apply by:

                    <?= e(formatDate(
                        $opportunity['application_deadline']
                    )) ?>

                </p>

                <a class="btn"
                   href="index.php?page=opportunity-details&id=<?= e(
                       $opportunity['opportunity_id']
                   ) ?>">

                    View opportunity &rarr;

                </a>

            </div>

        </article>

    <?php endforeach; ?>

</div>


<?php require __DIR__ . '/../layouts/footer.php'; ?>
