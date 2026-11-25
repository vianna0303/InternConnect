
<?php require __DIR__ . '/header.php'; ?>

<section class="hero <?= e($heroColour) ?>">

    <span class="eyebrow"><?= e($heroEyebrow) ?></span>

    <h1>

        Welcome, <?= e($_SESSION['name']) ?>.

    </h1>

    <p><?= e($heroDescription) ?></p>

</section>

<div class="stats-grid">

    <?php foreach ($dashboardStats as $stat): ?>

        <article class="stat-card">

            <span><?= e($stat['label']) ?></span>

            <h2><?= e($stat['value']) ?></h2>

        </article>

    <?php endforeach; ?>

</div>

<?php if (!empty($dashboardCounts)): ?>

    <section class="panel">

        <h3>Application overview</h3>

        <div class="application-summary-grid">

            <?php foreach (
                $dashboardCounts as $status => $count
            ): ?>

                <article class="application-summary-card
                    <?= e(applicationStatusClass($status)) ?>">

                    <span><?= e($status) ?></span>

                    <strong><?= e($count) ?></strong>

                </article>

            <?php endforeach; ?>

        </div>

    </section>

<?php endif; ?>

<section class="panel">

    <h3>Your workspace</h3>

    <p class="muted">

        Access the tools available for your role.

    </p>

    <div class="dashboard-quick-links">

        <?php foreach ($quickLinks as $link): ?>

            <a class="dashboard-quick-link"
               href="index.php?page=<?= e($link['page']) ?>">

                <strong><?= e($link['title']) ?></strong>

                <span><?= e($link['description']) ?></span>

                <small>Open workspace &rarr;</small>

            </a>

        <?php endforeach; ?>

    </div>

    <?php if (empty($quickLinks)): ?>

        <p class="muted">

            Account management tools will be available
            in the next development phase.

        </p>

    <?php endif; ?>

</section>

<?php require __DIR__ . '/footer.php'; ?>
