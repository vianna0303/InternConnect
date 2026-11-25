
<?php

class AuthController
{
    private $user;

    public function __construct(User $user)
    {
        $this->user = $user;
    }

    public function login()
    {
        verifyCsrf();

        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';

        $account = $this->user->findByEmail($email);

        if (!$account ||
            !password_verify($password, $account['password'])) {
            return 'Invalid email or password.';
        }

        if (!$account['is_active']) {
            return 'Your account is inactive.';
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = $account['user_id'];
        $_SESSION['name'] = $account['full_name'];
        $_SESSION['role'] = $account['role'];

        redirect('dashboard');
    }

    public function register()
    {
        verifyCsrf();

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['confirm_password'] ?? '';
        $role = $_POST['role'] ?? '';

        if ($name === '' ||
            !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return 'Enter a valid name and email.';
        }

        if (!in_array($role, ['student', 'organisation'], true)) {
            return 'Invalid account type.';
        }

        if (strlen($password) < 8) {
            return 'Password must have at least 8 characters.';
        }

        if ($password !== $confirm) {
            return 'Passwords do not match.';
        }

        if ($this->user->findByEmail($email)) {
            return 'This email is already registered.';
        }

        try {
            $this->user->register(
                $name, $email, $password, $role
            );
        } catch (PDOException $e) {
            return 'Registration failed. Please try again.';
        }

        $_SESSION['success'] =
            'Account created successfully. Please sign in.';

        redirect('login');
    }

    public function logout()
    {
        verifyCsrf();

        $_SESSION = [];
        session_destroy();

        redirect('login');
    }
}
