
<?php

class AdminController
{
    private Admin $admin;

    public function __construct(Admin $admin)
    {
        $this->admin = $admin;
    }

    private function field(array $source, string $key): string
    {
        $value = $source[$key] ?? '';

        return is_string($value) ? trim($value) : '';
    }

    private function roleLabel(string $role): string
    {
        return match ($role) {
            'student' => 'Student',
            'organisation' => 'Host Organisation',
            'cds' => 'CDS Officer',
            'admin' => 'Administrator',
            default => 'Unknown'
        };
    }

    public function users(): void
    {
        requireRole('admin');

        $search = mb_substr(
            $this->field($_GET, 'search'),
            0,
            150
        );

        $role = $this->field($_GET, 'role');
        $status = $this->field($_GET, 'status');

        if (!in_array(
            $role,
            ['', 'student', 'organisation', 'cds', 'admin'],
            true
        )) {
            $role = '';
        }

        if (!in_array(
            $status,
            ['', 'active', 'inactive'],
            true
        )) {
            $status = '';
        }

        $users = $this->admin->getUsers(
            $search,
            $role,
            $status
        );

        foreach ($users as &$user) {
            $user['role_label'] = $this->roleLabel(
                $user['role']
            );
        }

        unset($user);

        $statistics = $this->admin->getStatistics();

        require __DIR__ . '/../../views/admin/users.php';
    }

    public function createCds(): void
    {
        requireRole('admin');

        $error = '';
        $name = '';
        $email = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            verifyCsrf();

            $name = $this->field($_POST, 'full_name');
            $email = $this->field($_POST, 'email');

            $password = $_POST['password'] ?? '';
            $confirm = $_POST['confirm_password'] ?? '';

            if (!is_string($password)) {
                $password = '';
            }

            if (!is_string($confirm)) {
                $confirm = '';
            }

            if ($name === '' || $email === '') {
                $error = 'Please complete all required fields.';

            } elseif (mb_strlen($name) > 150) {
                $error = 'The name must not exceed 150 characters.';

            } elseif (
                mb_strlen($email) > 150 ||
                !filter_var($email, FILTER_VALIDATE_EMAIL)
            ) {
                $error = 'Please enter a valid email address.';

            } elseif (
                strlen($password) < 8 ||
                strlen($password) > 72
            ) {
                $error = 'Use a password between 8 and 72 bytes.';

            } elseif ($password !== $confirm) {
                $error = 'The passwords do not match.';

            } elseif ($this->admin->emailExists($email)) {
                $error = 'An account with this email already exists.';

            } else {
                try {
                    $this->admin->createCdsAccount(
                        $name,
                        $email,
                        $password
                    );

                    $_SESSION['success'] =
                        'CDS Officer account created successfully.';

                    redirect('admin-users');

                } catch (PDOException $exception) {
                    error_log($exception->getMessage());

                    $error = 'The account could not be created. '
                           . 'Please try again.';
                }
            }
        }

        require __DIR__ . '/../../views/admin/create-cds.php';
    }

    public function updateStatus(): void
    {
        requireRole('admin');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Method not allowed.');
        }

        verifyCsrf();

        $userId = filter_var(
            $_POST['user_id'] ?? null,
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 1]]
        );

        $action = $this->field($_POST, 'action');

        if (
            !$userId ||
            !in_array(
                $action,
                ['activate', 'deactivate'],
                true
            )
        ) {
            $_SESSION['error'] = 'Invalid account request.';
            redirect('admin-users');
        }

        $administratorId = (int) $_SESSION['user_id'];

        $user = $this->admin->findUser((int) $userId);

        if (!$user) {
            $_SESSION['error'] = 'User account not found.';
            redirect('admin-users');
        }

        if (
            (int) $userId === $administratorId ||
            $user['role'] === 'admin'
        ) {
            $_SESSION['error'] =
                'Administrator accounts cannot be modified here.';

            redirect('admin-users');
        }

        $active = $action === 'activate';

        if ((bool) $user['is_active'] === $active) {
            $_SESSION['success'] =
                'The account already has the requested status.';

            redirect('admin-users');
        }

        try {
            $updated = $this->admin->setAccountStatus(
                (int) $userId,
                $active,
                $administratorId
            );

            if ($updated) {
                $_SESSION['success'] = $active
                    ? 'User account activated successfully.'
                    : 'User account deactivated successfully.';
            } else {
                $_SESSION['error'] =
                    'No account status change was made.';
            }

        } catch (PDOException $exception) {
            error_log($exception->getMessage());

            $_SESSION['error'] =
                'The account status could not be updated.';
        }

        redirect('admin-users');
    }
}
