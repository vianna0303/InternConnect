
<?php

requireRole('student');

$pageTitle = 'Explore Opportunities';
$roleLabel = 'Student';
$page = 'student-opportunities';

require __DIR__ . '/../layouts/header.php';

?>

<section class="hero sage">

    <span class="eyebrow">
        DISCOVER YOUR NEXT CHAPTER
    </span>

    <h1>Find your opportunity.</h1>

    <p>
        Explore verified industrial attachment
        opportunities and discover your next step.
    </p>

</section>


<!-- Search and filters -->

<section class="panel profile-panel">

    <form method="GET" action="index.php">

        <input type="hidden"
               name="page"
               value="student-opportunities">


        <div class="search-grid">

            <div>

                <label for="search">
                    Search opportunities
                </label>

                <input type="search"
                       id="search"
                       name="search"
                       maxlength="150"
                       placeholder="Title, organisation or keyword..."
                       value="<?= e($search) ?>">

            </div>


            <div>

                <label for="programme">
                    Programme
                </label>

                <select id="programme"
                        name="programme">

                    <option value="">
                        All programmes
                    </option>

                    <?php foreach (
                        $filters['programmes'] as $item
                    ): ?>

                        <option value="<?= e($item) ?>"
                            <?= $programme === $item
                                ? 'selected'
                                : '' ?>>

                            <?= e($item) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>


            <div>

                <label for="location">
                    Location
                </label>

                <select id="location"
                        name="location">

                    <option value="">
                        All locations
                    </option>

                    <?php foreach (
                        $filters['locations'] as $item
                    ): ?>

                        <option value="<?= e($item) ?>"
                            <?= $location === $item
                                ? 'selected'
                                : '' ?>>

                            <?= e($item) ?>

                        </option>

                    <?php endforeach; ?>

                </select>

            </div>

        </div>


        <div class="form-actions">

            <a class="btn btn-outline"
               href="index.php?page=student-opportunities">

                Clear filters

            </a>

            <button type="submit" class="btn">

                Search opportunities

            </button>

        </div>

    </form>

</section>


<div class="workspace-heading">

    <div>

        <h2>Explore opportunities</h2>

        <p class="muted">

            <?= count($opportunities) ?>
            opportunity record(s) found

        </p>

    </div>

</div>


<?php if (empty($opportunities)): ?>

    <section class="panel empty-state">

        <div class="empty-icon">

            <img src="assets/images/logo.svg"
                 alt="">

        </div>

        <h3>No opportunities found.</h3>

        <p class="muted">

            Try changing your search filters or
            check again when new opportunities are published.

        </p>

    </section>

<?php endif; ?>


<div class="opportunity-grid">

    <?php foreach ($opportunities as $opportunity): ?>

        <article class="opportunity-card">

            <div class="card-heading">

                <div class="opportunity-icon">

                    <img src="assets/images/logo.svg"
                         alt="">

                </div>

                <span class="status-pill status-verified">

                    Verified organisation

                </span>

            </div>


            <h3><?= e($opportunity['title']) ?></h3>

            <p class="organisation-name">

                <?= e($opportunity['organisation_name']) ?>

            </p>

            <p class="muted">

                <?= e($opportunity['location']) ?>
                &middot;
                <?= e($opportunity['required_programme']) ?>

            </p>


            <div class="skill-tags">

                <?php foreach (
                    $opportunity['skills'] as $skill
                ): ?>

                    <span><?= e($skill) ?></span>

                <?php endforeach; ?>

            </div>


            <p class="deadline">

                Apply by:
                <?= e(formatDate(
                    $opportunity['application_deadline']
                )) ?>

            </p>


            <a class="btn card-button"
               href="index.php?page=opportunity-details&id=<?= e($opportunity['opportunity_id']) ?>">

                View opportunity &rarr;

            </a>

        </article>

    <?php endforeach; ?>

</div>


<?php require __DIR__ . '/../layouts/footer.php'; ?>
