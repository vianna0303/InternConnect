
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Register | InternConnect</title>

    <link rel="icon" href="assets/images/logo.svg">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="auth-layout">

    <?php require __DIR__ . '/../layouts/auth-brand.php'; ?>

    <section class="auth-content">

        <div class="auth-form">

            <span class="eyebrow">YOUR JOURNEY BEGINS</span>

            <h2>Create an account</h2>

            <p class="muted">
                Take the first step towards new opportunities.
            </p>

            <?php if ($error): ?>
                <div class="alert error">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST"
                  action="index.php?page=register">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= e(csrfToken()) ?>">

                <label for="role">I am a...</label>

                <select name="role" id="role" required>
                    <option value="">Select account type</option>
                    <option value="student">Student</option>
                    <option value="organisation">
                        Host Organisation
                    </option>
                </select>

                <label for="name">
                    Full name / Organisation name
                </label>

                <input type="text"
                       id="name"
                       name="name"
                       maxlength="150"
                       placeholder="Enter your name"
                       required>

                <label for="email">Email address</label>

                <input type="email"
                       id="email"
                       name="email"
                       maxlength="150"
                       placeholder="you@example.com"
                       autocomplete="email"
                       required>

                <label for="password">Password</label>

                <div class="password-field">

                    <input type="password"
                           id="password"
                           name="password"
                           minlength="8"
                           autocomplete="new-password"
                           placeholder="At least 8 characters"
                           required>

                    <button type="button"
                            class="password-toggle"
                            onclick="togglePassword(this, 'password')">
                        Show
                    </button>

                </div>

                <label for="confirm_password">
                    Confirm password
                </label>

                <div class="password-field">

                    <input type="password"
                           id="confirm_password"
                           name="confirm_password"
                           autocomplete="new-password"
                           placeholder="Repeat your password"
                           required>

                    <button type="button"
                            class="password-toggle"
                            onclick="togglePassword(this, 'confirm_password')">
                        Show
                    </button>

                </div>

                <button class="btn" type="submit">
                    Create account &rarr;
                </button>

            </form>

            <p class="auth-link">
                Already registered?
                <a href="index.php?page=login">Sign in</a>
            </p>

        </div>

    </section>

</div>

<script src="assets/js/auth.js"></script>

</body>
</html>
