
<?php

// Return the appropriate CSS class for a status
function statusClass($status)
{
    $classes = [
        'Draft' => 'status-draft',

        'Pending Verification' => 'status-pending',

        'Verified' => 'status-verified',

        'Approved' => 'status-approved',

        'Rejected' => 'status-rejected',

        'Published' => 'status-published'
    ];

    return $classes[$status] ?? 'status-draft';
}


// Display dates in a readable format
function formatDate($date)
{
    if (!$date) {

        return 'Not specified';
    }

    $timestamp = strtotime($date);

    if ($timestamp === false) {

        return 'Invalid date';
    }

    return date('d M Y', $timestamp);
}
