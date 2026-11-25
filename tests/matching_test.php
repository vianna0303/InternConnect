
<?php

// Run this test from the terminal only.

if (PHP_SAPI !== 'cli') {

    http_response_code(403);

    exit('Terminal access only.');
}

require_once __DIR__
    . '/../app/config/database.php';

require_once __DIR__
    . '/../app/services/MatchingService.php';

$pdo = Database::connect();

$service = new MatchingService($pdo);

$passed = 0;

$failed = 0;


// Simple test assertion

function check(
    $name,
    $actual,
    $expected
) {
    global $passed, $failed;

    if ($actual === $expected) {

        echo "[PASS] " . $name . PHP_EOL;

        $passed++;

    } else {

        echo "[FAIL] " . $name . PHP_EOL;

        echo "Expected: " .
            var_export($expected, true) .
            PHP_EOL;

        echo "Actual: " .
            var_export($actual, true) .
            PHP_EOL;

        $failed++;
    }
}


echo PHP_EOL;

echo "INTERNCONNECT MATCHING TESTS" . PHP_EOL;

echo "============================" . PHP_EOL;


// Programme tests

check(
    'Programme exact match',
    $service->matchProgramme(
        'BBIT',
        'BBIT'
    )['status'],
    'Met'
);

check(
    'Programme case-insensitive match',
    $service->matchProgramme(
        ' bbit ',
        'BBIT'
    )['status'],
    'Met'
);

check(
    'Programme mismatch',
    $service->matchProgramme(
        'BBIT',
        'BCOM'
    )['status'],
    'Not Met'
);

check(
    'Missing programme',
    $service->matchProgramme(
        '',
        'BBIT'
    )['status'],
    'Not Assessed'
);


// Skills tests

check(
    'All required skills present',
    $service->matchSkills(
        ['HTML', 'CSS', 'PHP', 'SQL'],
        ['HTML', 'PHP']
    )['status'],
    'Met'
);

check(
    'Some required skills missing',
    $service->matchSkills(
        ['HTML'],
        ['HTML', 'PHP']
    )['status'],
    'Not Met'
);

check(
    'No required skills matched',
    $service->matchSkills(
        ['Accounting'],
        ['PHP', 'SQL']
    )['status'],
    'Not Met'
);

check(
    'Student has not entered skills',
    $service->matchSkills(
        [],
        ['PHP']
    )['status'],
    'Not Assessed'
);

check(
    'Opportunity has no required skills',
    $service->matchSkills(
        ['PHP'],
        []
    )['status'],
    'Not Assessed'
);


// Availability tests

check(
    'Availability covers attachment',
    $service->matchAvailability(
        '2027-01-01',
        '2027-03-01',
        '2027-01-01',
        '2027-03-31'
    )['status'],
    'Met'
);

check(
    'Availability does not cover start date',
    $service->matchAvailability(
        '2027-02-01',
        '2027-03-01',
        '2027-01-01',
        '2027-03-31'
    )['status'],
    'Not Met'
);

check(
    'Availability does not cover end date',
    $service->matchAvailability(
        '2027-01-01',
        '2027-02-01',
        '2027-01-01',
        '2027-03-31'
    )['status'],
    'Not Met'
);

check(
    'Missing availability',
    $service->matchAvailability(
        null,
        null,
        '2027-01-01',
        '2027-03-31'
    )['status'],
    'Not Assessed'
);

check(
    'Invalid calendar date',
    $service->matchAvailability(
        '2027-02-30',
        '2027-03-01',
        '2027-01-01',
        '2027-03-31'
    )['status'],
    'Not Assessed'
);


// Location tests

check(
    'Location exact match',
    $service->matchLocation(
        'Nairobi',
        'Nairobi'
    )['status'],
    'Met'
);

check(
    'Location case-insensitive match',
    $service->matchLocation(
        ' nairobi ',
        'NAIROBI'
    )['status'],
    'Met'
);

check(
    'Different locations',
    $service->matchLocation(
        'Nairobi',
        'Mombasa'
    )['status'],
    'Not Met'
);

check(
    'Missing location',
    $service->matchLocation(
        '',
        'Nairobi'
    )['status'],
    'Not Assessed'
);


// Complete matching tests

$student = [

    'programme' => 'BBIT',

    'location' => 'Nairobi',

    'available_from' => '2027-01-01',

    'available_to' => '2027-03-01'
];

$studentSkills = [
    'HTML',
    'CSS',
    'PHP',
    'SQL'
];

$opportunity = [

    'required_programme' => 'BBIT',

    'location' => 'Nairobi',

    'start_date' => '2027-01-01',

    'end_date' => '2027-03-31'
];


$fullMatch = $service->evaluate(
    $student,
    $studentSkills,
    $opportunity,
    ['HTML', 'PHP']
);

check(
    'Overall full match',
    $fullMatch['classification'],
    'Full Match'
);


$partialMatch = $service->evaluate(
    $student,
    $studentSkills,
    $opportunity,
    ['Networking']
);

check(
    'Overall partial match',
    $partialMatch['classification'],
    'Partial Match'
);


$nonMatchingOpportunity = [

    'required_programme' => 'BCOM',

    'location' => 'Mombasa',

    'start_date' => '2027-04-01',

    'end_date' => '2027-06-30'
];

$noMatch = $service->evaluate(
    $student,
    $studentSkills,
    $nonMatchingOpportunity,
    ['Accounting']
);

check(
    'Overall no confirmed match',
    $noMatch['classification'],
    'No Confirmed Match'
);


$incompleteMatch = $service->evaluate(
    [],
    [],
    $opportunity,
    ['PHP']
);

check(
    'Incomplete profile classification',
    $incompleteMatch['classification'],
    'No Confirmed Match'
);

check(
    'Four matching criteria returned',
    count($fullMatch['criteria']),
    4
);

check(
    'Missing skill explanation',
    str_contains(
        $partialMatch['criteria']['Skills']['explanation'],
        'Networking'
    ),
    true
);


// Test summary

echo PHP_EOL;

echo "============================" . PHP_EOL;

echo "Passed: " . $passed . PHP_EOL;

echo "Failed: " . $failed . PHP_EOL;

echo "Total: " . ($passed + $failed) . PHP_EOL;

echo PHP_EOL;

exit($failed > 0 ? 1 : 0);
