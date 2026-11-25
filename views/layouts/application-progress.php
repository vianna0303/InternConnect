
<?php

$currentStatus = $application['status'];

$reviewReached = in_array(
    $currentStatus,
    ['Under Review', 'Accepted', 'Rejected'],
    true
);

$decisionReached = in_array(
    $currentStatus,
    ['Accepted', 'Rejected'],
    true
);

$steps = [

    [
        'label' => 'Submitted',
        'complete' => true,
        'icon' => '✓'
    ],

    [
        'label' => 'Under Review',
        'complete' => $reviewReached,
        'icon' => $reviewReached ? '✓' : '2'
    ],

    [
        'label' => $decisionReached
            ? $currentStatus
            : 'Decision',

        'complete' => $decisionReached,

        'icon' => $currentStatus === 'Rejected'
            ? '×'
            : ($decisionReached ? '✓' : '3')
    ]
];

?>

<div class="application-progress"
     aria-label="Application progress">

    <?php foreach ($steps as $index => $step): ?>

        <?php if ($index > 0): ?>

            <div class="progress-line <?= $step['complete']
                ? 'progress-line-complete'
                : '' ?>"></div>

        <?php endif; ?>

        <div class="progress-step">

            <span class="progress-circle
                <?= $step['complete']
                    ? 'progress-complete'
                    : '' ?>
                <?= $step['label'] === 'Rejected'
                    ? 'progress-rejected'
                    : '' ?>">

                <?= e($step['icon']) ?>

            </span>

            <span class="progress-label">

                <?= e($step['label']) ?>

            </span>

        </div>

    <?php endforeach; ?>

</div>
