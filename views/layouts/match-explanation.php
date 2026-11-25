
<?php

$matchClasses = [
    'Full Match' => 'match-full',

    'Partial Match' => 'match-partial',

    'No Confirmed Match' => 'match-none'
];

$criterionClasses = [
    'Met' => 'criterion-met',

    'Not Met' => 'criterion-not-met',

    'Not Assessed' => 'criterion-unknown'
];

$criterionIcons = [
    'Met' => '✓',

    'Not Met' => '×',

    'Not Assessed' => '?'
];

?>

<div class="match-explanation">

    <div class="match-heading">

        <h4>Why this opportunity matches you</h4>

        <span class="match-badge <?= e(
            $matchClasses[$match['classification']]
            ?? 'match-none'
        ) ?>">

            <?= e($match['classification']) ?>

        </span>

    </div>


    <?php foreach (
        $match['criteria'] as $criterion => $result
    ): ?>

        <div class="criterion-row">

            <span class="criterion-icon <?= e(
                $criterionClasses[$result['status']]
                ?? 'criterion-unknown'
            ) ?>"
                  aria-hidden="true">

                <?= e(
                    $criterionIcons[$result['status']]
                    ?? '?'
                ) ?>

            </span>


            <div class="criterion-content">

                <strong>

                    <?= e($criterion) ?>

                </strong>

                <p>

                    <?= e($result['explanation']) ?>

                </p>

            </div>


            <span class="criterion-status <?= e(
                $criterionClasses[$result['status']]
                ?? 'criterion-unknown'
            ) ?>">

                <?= e($result['status']) ?>

            </span>

        </div>

    <?php endforeach; ?>


    <p class="match-disclaimer">

        Matching results are based on your current
        profile and the requirements specified by
        the host organisation.

        They do not guarantee attachment placement.

    </p>

</div>
