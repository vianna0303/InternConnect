
<?php

function applicationStatuses(): array
{
    return [
        'Submitted',
        'Under Review',
        'Accepted',
        'Rejected'
    ];
}

function applicationStatusClass($status): string
{
    $classes = [
        'Submitted' => 'application-submitted',
        'Under Review' => 'application-review',
        'Accepted' => 'application-accepted',
        'Rejected' => 'application-rejected'
    ];

    return $classes[$status]
        ?? 'application-submitted';
}

function applicationCounts(array $applications): array
{
    $counts = array_fill_keys(
        applicationStatuses(),
        0
    );

    foreach ($applications as $application) {

        $status = $application['status'];

        if (isset($counts[$status])) {

            $counts[$status]++;
        }
    }

    return $counts;
}

function applicationFilter(): string
{
    $filter = $_GET['status'] ?? 'all';

    if (
        !is_string($filter)
        || !in_array(
            $filter,
            array_merge(
                ['all'],
                applicationStatuses()
            ),
            true
        )
    ) {
        return 'all';
    }

    return $filter;
}

function filterApplications(
    array $applications,
    string $filter
): array
{
    if ($filter === 'all') {

        return $applications;
    }

    return array_values(
        array_filter(
            $applications,
            fn($item) =>
                $item['status'] === $filter
        )
    );
}

function applicationDate($date): string
{
    if (empty($date)) {

        return 'Not provided';
    }

    $timestamp = strtotime($date);

    if ($timestamp === false) {

        return 'Not provided';
    }

    return date('d M Y, H:i', $timestamp);
}

function applicationRequestId(): int
{
    $id = filter_var(
        $_GET['id'] ?? null,
        FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1]]
    );

    if ($id === false) {

        http_response_code(400);

        exit('Invalid record ID.');
    }

    return $id;
}
