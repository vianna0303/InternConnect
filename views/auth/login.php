
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Sign In | InternConnect</title>

    <link rel="icon" href="assets/images/logo.svg">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="auth-layout">

    <?php require __DIR__ . '/../layouts/auth-brand.php'; ?>

    <section class="auth-content">

        <div class="auth-form">

            <span class="eyebrow">WELCOME BACK</span>

            <h2>Sign in</h2>

            <p class="muted">
                One step closer to your next opportunity.
            </p>

            <?php if ($error): ?>
                <div class="alert error">
                    <?= e($error) ?>
                </div>
            <?php endif; ?>

            <?php if (!empty($_SESSION['success'])): ?>

                <div class="alert success">
                    <?= e($_SESSION['success']) ?>
                </div>

                <?php unset($_SESSION['success']); ?>

            <?php endif; ?>

            <form method="POST"
                  action="index.php?page=login">

                <input type="hidden"
                       name="csrf_token"
                       value="<?= e(csrfToken()) ?>">

                <label for="email">Email address</label>

                <input type="email"
                       id="email"
                       name="email"
                       placeholder="you@example.com"
                       autocomplete="email"
                       required>

                <label for="password">Password</label>

                <div class="password-field">

                    <input type="password"
                           id="password"
                           name="password"
                           placeholder="Enter your password"
                           autocomplete="current-password"
                           required>

                    <button type="button"
                            class="password-toggle"
                            onclick="togglePassword(this, 'password')">
                        Show
                    </button>

                </div>

                <button class="btn" type="submit">
                    Sign in &rarr;
                </button>

            </form>

            <p class="auth-link">
                New here?
                <a href="index.php?page=register">
                    Create an account
                </a>
            </p>

            <div class="auth-footer">
                Industrial attachment, made simpler.
            </div>

        </div>

    </section>

</div>

<script src="assets/js/auth.js"></script>

</body>
</html>
