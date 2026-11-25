
<?php

function requireLogin()
{
    if (empty($_SESSION['user_id'])) {
        redirect('login');
    }
}

function requireRole($role)
{
    requireLogin();

    if ($_SESSION['role'] !== $role) {
        http_response_code(403);
        exit('Access denied.');
    }
}
