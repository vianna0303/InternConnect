
<?php

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Command line access only.');
}

require_once __DIR__ . '/../app/config/database.php';
require_once __DIR__ . '/../app/models/Admin.php';

$pdo = Database::connect();
$admin = new Admin($pdo);

$passed = 0;
$failed = 0;

function check(string $name, bool $condition): void
{
    global $passed, $failed;

    if ($condition) {
        $passed++;
        echo "[PASS] {$name}" . PHP_EOL;
    } else {
        $failed++;
        echo "[FAIL] {$name}" . PHP_EOL;
    }
}

function containsUser(array $users, int $id): bool
{
    foreach ($users as $user) {
        if ((int) $user['user_id'] === $id) {
            return true;
        }
    }

    return false;
}

echo PHP_EOL;
echo "INTERNCONNECT - ADMIN MODEL TESTS" . PHP_EOL;
echo str_repeat('=', 45) . PHP_EOL;

try {
    $pdo->beginTransaction();

    $suffix = bin2hex(random_bytes(6));

    $testEmail = "admin-test-{$suffix}@example.com";
    $cdsEmail = "cds-test-{$suffix}@example.com";

    $password = 'IntegrationTest123!';

    $initialStats = $admin->getStatistics();

    $stmt = $pdo->prepare("
        INSERT INTO users (
            full_name,
            email,
            password,
            role,
            is_active
        )
        VALUES (?, ?, ?, 'admin', 1)
    ");

    $stmt->execute([
        'Temporary Test Administrator',
        $testEmail,
        password_hash($password, PASSWORD_DEFAULT)
    ]);

    $administratorId = (int) $pdo->lastInsertId();

    // Test 1: Create CDS account

    $cdsId = $admin->createCdsAccount(
        'Temporary Test CDS Officer',
        $cdsEmail,
        $password
    );

    check(
        'CDS account created',
        $cdsId > 0
    );

    $cdsUser = $admin->findUser($cdsId);

    // Test 2: Correct role

    check(
        'New account has CDS role',
        $cdsUser !== null &&
        $cdsUser['role'] === 'cds'
    );

    // Test 3: Active by default

    check(
        'New account is active',
        (int) $cdsUser['is_active'] === 1
    );

    // Test 4: Password hashing

    $stmt = $pdo->prepare("
        SELECT password
        FROM users
        WHERE user_id = ?
    ");

    $stmt->execute([$cdsId]);

    $storedPassword = $stmt->fetchColumn();

    check(
        'Password is securely hashed',
        is_string($storedPassword) &&
        $storedPassword !== $password &&
        password_verify($password, $storedPassword)
    );

    // Test 5: Duplicate email detection

    check(
        'Existing email detected',
        $admin->emailExists($cdsEmail)
    );

    // Test 6: Unknown email

    check(
        'Unknown email not detected',
        !$admin->emailExists(
            "missing-{$suffix}@example.com"
        )
    );

    // Test 7: Search

    $searchResults = $admin->getUsers($cdsEmail);

    check(
        'Email search returns correct account',
        count($searchResults) === 1 &&
        containsUser($searchResults, $cdsId)
    );

    // Test 8: Role filtering

    $roleResults = $admin->getUsers('', 'cds');

    $correctRoles = true;

    foreach ($roleResults as $user) {
        if ($user['role'] !== 'cds') {
            $correctRoles = false;
        }
    }

    check(
        'CDS role filter works',
        $correctRoles &&
        containsUser($roleResults, $cdsId)
    );

    // Test 9: Deactivate account

    $deactivated = $admin->setAccountStatus(
        $cdsId,
        false,
        $administratorId
    );

    check(
        'Account deactivation works',
        $deactivated &&
        (int) $admin->findUser($cdsId)['is_active'] === 0
    );

    // Test 10: Inactive filter

    $inactiveUsers = $admin->getUsers(
        '',
        '',
        'inactive'
    );

    check(
        'Inactive account filter works',
        containsUser($inactiveUsers, $cdsId)
    );

    // Test 11: Active filter

    $activeUsers = $admin->getUsers(
        '',
        '',
        'active'
    );

    check(
        'Inactive account excluded from active filter',
        !containsUser($activeUsers, $cdsId)
    );

    // Test 12: Reactivate account

    $reactivated = $admin->setAccountStatus(
        $cdsId,
        true,
        $administratorId
    );

    check(
        'Account reactivation works',
        $reactivated &&
        (int) $admin->findUser($cdsId)['is_active'] === 1
    );

    // Test 13: Self-deactivation protection

    $selfDeactivation = $admin->setAccountStatus(
        $administratorId,
        false,
        $administratorId
    );

    check(
        'Administrator cannot deactivate own account',
        !$selfDeactivation &&
        (int) $admin->findUser(
            $administratorId
        )['is_active'] === 1
    );

    // Test 14: Other administrator protection

    $stmt = $pdo->prepare("
        INSERT INTO users (
            full_name,
            email,
            password,
            role,
            is_active
        )
        VALUES (?, ?, ?, 'admin', 1)
    ");

    $stmt->execute([
        'Second Temporary Administrator',
        "second-admin-{$suffix}@example.com",
        password_hash($password, PASSWORD_DEFAULT)
    ]);

    $secondAdminId = (int) $pdo->lastInsertId();

    $otherAdminDeactivation = $admin->setAccountStatus(
        $secondAdminId,
        false,
        $administratorId
    );

    check(
        'Other administrator accounts are protected',
        !$otherAdminDeactivation &&
        (int) $admin->findUser(
            $secondAdminId
        )['is_active'] === 1
    );

    // Test 15: Missing account

    $missingId = 2147483647;

    check(
        'Nonexistent account handled safely',
        $admin->findUser($missingId) === null &&
        !$admin->setAccountStatus(
            $missingId,
            false,
            $administratorId
        )
    );

    // Test 16: Password not exposed

    $directoryUsers = $admin->getUsers($cdsEmail);

    check(
        'Password hash excluded from directory',
        count($directoryUsers) === 1 &&
        !array_key_exists(
            'password',
            $directoryUsers[0]
        )
    );

    // Test 17: Statistics

    $finalStats = $admin->getStatistics();

    check(
        'Account statistics update correctly',
        (int) $finalStats['total_users'] ===
            (int) $initialStats['total_users'] + 3 &&
        (int) $finalStats['cds_officers'] ===
            (int) $initialStats['cds_officers'] + 1 &&
        (int) $finalStats['administrators'] ===
            (int) $initialStats['administrators'] + 2
    );

    // Test 18: Combined filters

    $combined = $admin->getUsers(
        $cdsEmail,
        'cds',
        'active'
    );

    check(
        'Combined search and filters work',
        count($combined) === 1 &&
        containsUser($combined, $cdsId)
    );

} catch (Throwable $exception) {
    $failed++;

    echo "[ERROR] "
        . $exception->getMessage()
        . PHP_EOL;

} finally {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();

        echo PHP_EOL;
        echo "Temporary test records rolled back."
            . PHP_EOL;
    }
}

echo PHP_EOL;
echo str_repeat('=', 45) . PHP_EOL;
echo "Passed: {$passed}" . PHP_EOL;
echo "Failed: {$failed}" . PHP_EOL;
echo "Total: " . ($passed + $failed) . PHP_EOL;

exit($failed > 0 ? 1 : 0);
