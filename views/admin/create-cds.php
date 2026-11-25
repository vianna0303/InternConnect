
<?php

requireRole('admin');

$pageTitle = 'Create CDS Account';
$roleLabel = 'Administrator';
$page = 'admin-create-cds';

require __DIR__ . '/../layouts/header.php';

?>

<section class="hero lavender">

    <span class="eyebrow">GROW YOUR TEAM</span>

    <h1>Welcome a new CDS Officer.</h1>

    <p>
        Create a secure account for a Career Development
        Services officer responsible for attachment
        verification and placement oversight.
    </p>

</section>

<div class="admin-create-layout">

    <section class="panel admin-panel">

        <div class="section-heading">

            <span class="section-number">01</span>

            <div>
                <h3>Account information</h3>

                <p class="muted">
                    Enter the new officer's account details.
                </p>
            </div>

        </div>

        <?php if (!empty($error)): ?>

            <div class="alert error">
                <?= e($error) ?>
            </div>

        <?php endif; ?>

        <form method="POST"
              action="index.php?page=admin-create-cds">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrfToken()) ?>">

            <label for="full_name">Full name</label>

            <input type="text"
                   id="full_name"
                   name="full_name"
                   maxlength="150"
                   value="<?= e($name) ?>"
                   placeholder="Enter the officer's full name"
                   required>

            <label for="email">Email address</label>

            <input type="email"
                   id="email"
                   name="email"
                   maxlength="150"
                   value="<?= e($email) ?>"
                   placeholder="officer@example.com"
                   required>

            <label for="account_role">Account role</label>

            <input type="text"
                   id="account_role"
                   value="CDS Officer"
                   readonly>

            <small class="field-hint">
                This account will be assigned the CDS Officer role.
            </small>

            <div class="admin-form-divider"></div>

            <div class="section-heading">

                <span class="section-number">02</span>

                <div>
                    <h3>Account security</h3>

                    <p class="muted">
                        Set a unique initial password.
                    </p>
                </div>

            </div>

            <label for="password">Password</label>

            <div class="password-field">

                <input type="password"
                       id="password"
                       name="password"
                       minlength="8"
                       maxlength="72"
                       autocomplete="new-password"
                       required>

                <button type="button"
                        class="password-toggle"
                        onclick="togglePassword(this, 'password')">
                    Show
                </button>

            </div>

            <small class="field-hint">
                Use at least eight characters.
            </small>

            <label for="confirm_password">
                Confirm password
            </label>

            <div class="password-field">

                <input type="password"
                       id="confirm_password"
                       name="confirm_password"
                       minlength="8"
                       maxlength="72"
                       autocomplete="new-password"
                       required>

                <button type="button"
                        class="password-toggle"
                        onclick="togglePassword(
                            this,
                            'confirm_password'
                        )">
                    Show
                </button>

            </div>

            <div class="form-actions">

                <a href="index.php?page=admin-users"
                   class="btn btn-outline">
                    Cancel
                </a>

                <button type="submit" class="btn">
                    Create CDS Account
                </button>

            </div>

        </form>

    </section>

    <aside class="admin-permissions-card">

        <div class="admin-permissions-icon">CDS</div>

        <span class="eyebrow">ROLE OVERVIEW</span>

        <h3>Career Development Services</h3>

        <p>
            The new officer will have access to
            the CDS workspace.
        </p>

        <div class="admin-permission-item">
            <span>✓</span>
            Verify host organisations
        </div>

        <div class="admin-permission-item">
            <span>✓</span>
            Review attachment opportunities
        </div>

        <div class="admin-permission-item">
            <span>✓</span>
            Approve and publish opportunities
        </div>

        <div class="admin-permission-item">
            <span>✓</span>
            View application and placement summaries
        </div>

        <div class="admin-form-divider"></div>

        <p class="muted">
            CDS accounts are created by administrators
            and cannot be registered through the public
            registration page.
        </p>

        <p class="muted">
            Share initial login credentials securely
            with the authorised officer.
        </p>

    </aside>

</div>

<script src="assets/js/auth.js"></script>

<?php require __DIR__ . '/../layouts/footer.php'; ?>
