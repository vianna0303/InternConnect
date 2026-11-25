
<?php

requireRole('admin');

$pageTitle = 'User Accounts';
$roleLabel = 'Administrator';
$page = 'admin-users';

// Preserve the selected filters before loading the layout.
$selectedRole = $role;
$selectedStatus = $status;

require __DIR__ . '/../layouts/header.php';

?>

<section class="hero rose">
    <span class="eyebrow">ACCOUNT MANAGEMENT</span>

    <h1>Manage your community.</h1>

    <p>
        Maintain secure access and oversee the accounts
        that make InternConnect possible.
    </p>
</section>

<?php if (!empty($_SESSION['success'])): ?>
    <div class="alert success">
        <?= e($_SESSION['success']) ?>
    </div>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (!empty($_SESSION['error'])): ?>
    <div class="alert error">
        <?= e($_SESSION['error']) ?>
    </div>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>

<section class="stats-grid">

    <div class="stat-card">
        <span>Total accounts</span>
        <h2><?= e($statistics['total_users']) ?></h2>
    </div>

    <div class="stat-card">
        <span>Active accounts</span>
        <h2><?= e($statistics['active_users']) ?></h2>
    </div>

    <div class="stat-card">
        <span>Inactive accounts</span>
        <h2><?= e($statistics['inactive_users']) ?></h2>
    </div>

    <div class="stat-card">
        <span>CDS Officers</span>
        <h2><?= e($statistics['cds_officers']) ?></h2>
    </div>

</section>

<section class="panel admin-panel">

    <div class="admin-section-heading">

        <div>
            <span class="eyebrow">DIRECTORY</span>
            <h3>Registered users</h3>

            <p class="muted">
                Search, filter and manage system access.
            </p>
        </div>

        <a href="index.php?page=admin-create-cds"
           class="btn">
            + Create CDS Account
        </a>

    </div>

<form method="GET"
      action="index.php"
      class="admin-filter-form">

    <input type="hidden"
           name="page"
           value="admin-users">

    <div class="admin-search">

        <label for="search">Search users</label>

        <input type="search"
               id="search"
               name="search"
               maxlength="150"
               placeholder="Name or email address"
               value="<?= e($search) ?>">

    </div>

    <div>

        <label for="role">Account role</label>

        <select id="role" name="role">

            <option value=""
                <?= $selectedRole === '' ? 'selected' : '' ?>>
                All roles
            </option>

            <option value="student"
                <?= $selectedRole === 'student' ? 'selected' : '' ?>>
                Student
            </option>

            <option value="organisation"
                <?= $selectedRole === 'organisation' ? 'selected' : '' ?>>
                Host Organisation
            </option>

            <option value="cds"
                <?= $selectedRole === 'cds' ? 'selected' : '' ?>>
                CDS Officer
            </option>

            <option value="admin"
                <?= $selectedRole === 'admin' ? 'selected' : '' ?>>
                Administrator
            </option>

        </select>

    </div>

    <div>

        <label for="status">Account status</label>

        <select id="status" name="status">

            <option value=""
                <?= $selectedStatus === '' ? 'selected' : '' ?>>
                All statuses
            </option>

            <option value="active"
                <?= $selectedStatus === 'active' ? 'selected' : '' ?>>
                Active
            </option>

            <option value="inactive"
                <?= $selectedStatus === 'inactive' ? 'selected' : '' ?>>
                Inactive
            </option>

        </select>

    </div>

    <div class="admin-filter-actions">

        <button type="submit" class="btn">
            Filter
        </button>

        <a href="index.php?page=admin-users"
           class="btn btn-outline">
            Reset
        </a>

    </div>

</form>


    <p class="muted admin-result-count">
        Showing <?= count($users) ?> account(s)
    </p>

    <?php if (empty($users)): ?>

        <div class="admin-empty">

            <div class="admin-empty-icon">?</div>

            <h3>No accounts found.</h3>

            <p>
                Try a different name, email address
                or combination of filters.
            </p>

            <a href="index.php?page=admin-users"
               class="btn btn-outline">
                Clear filters
            </a>

        </div>

    <?php else: ?>

        <div class="admin-table-wrapper">

            <table class="admin-table">

                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Date joined</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                <?php foreach ($users as $user): ?>

                    <tr>

                        <td>

                            <div class="admin-user">

                                <div class="admin-avatar
                                    role-<?= e($user['role']) ?>">

                                    <?= e(mb_strtoupper(
                                        mb_substr(
                                            $user['full_name'],
                                            0,
                                            1
                                        )
                                    )) ?>

                                </div>

                                <div>

                                    <strong>
                                        <?= e($user['full_name']) ?>
                                    </strong>

                                    <small>
                                        <?= e($user['email']) ?>
                                    </small>

                                    <?php if (
                                        (int) $user['user_id'] ===
                                        (int) $_SESSION['user_id']
                                    ): ?>

                                        <span class="admin-you">
                                            Your account
                                        </span>

                                    <?php endif; ?>

                                </div>

                            </div>

                        </td>

                        <td>

                            <span class="admin-role
                                role-<?= e($user['role']) ?>">

                                <?= e($user['role_label']) ?>

                            </span>

                        </td>

                        <td>

                            <span class="admin-status
                                <?= $user['is_active']
                                    ? 'account-active'
                                    : 'account-inactive' ?>">

                                <span class="status-dot"></span>

                                <?= $user['is_active']
                                    ? 'Active'
                                    : 'Inactive' ?>

                            </span>

                        </td>

                        <td>
                            <?= e(date(
                                'd M Y',
                                strtotime($user['created_at'])
                            )) ?>
                        </td>

                        <td>

                            <?php if ($user['role'] === 'admin'): ?>

                                <span class="admin-protected">
                                    Protected
                                </span>

                            <?php else: ?>

                                <form method="POST"
                                      action="index.php?page=admin-user-status"
                                      onsubmit="return confirm(
                                          'Are you sure you want to change this account status?'
                                      );">

                                    <input type="hidden"
                                           name="csrf_token"
                                           value="<?= e(csrfToken()) ?>">

                                    <input type="hidden"
                                           name="user_id"
                                           value="<?= e($user['user_id']) ?>">

                                    <?php if ($user['is_active']): ?>

                                        <button type="submit"
                                                name="action"
                                                value="deactivate"
                                                class="admin-action deactivate-btn">
                                            Deactivate
                                        </button>

                                    <?php else: ?>

                                        <button type="submit"
                                                name="action"
                                                value="activate"
                                                class="admin-action activate-btn">
                                            Activate
                                        </button>

                                    <?php endif; ?>

                                </form>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    <?php endif; ?>

</section>

<div class="admin-info-note">

    <strong>A note on account access</strong>

    <p>
        Deactivating an account prevents the user from
        accessing InternConnect. Existing profiles,
        opportunities and application records are retained.
        An inactive account can be activated again when needed.
    </p>

</div>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
