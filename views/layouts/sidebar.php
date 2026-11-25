
<aside class="sidebar">

    <!-- InternConnect branding -->
    <div class="brand">

        <img src="assets/images/logo.svg"
             alt="InternConnect logo">

        <span>InternConnect</span>

    </div>

    <p class="sidebar-caption">
        FROM CAMPUS TO CAREER
    </p>

    <!-- Navigation heading -->
    <span class="menu-heading">
        WORKSPACE
    </span>

    <!-- Navigation menu -->
    <nav>

        <a class="nav-link <?= $page === 'dashboard' ? 'active' : '' ?>"
           href="index.php?page=dashboard">

            Overview

        </a>

    </nav>

    <!-- Bottom section -->
    <div class="sidebar-bottom">

        <p>
            <?= e($roleLabel) ?> workspace
        </p>

        <!-- Secure logout form -->
        <form method="POST"
              action="index.php?page=logout">

            <input type="hidden"
                   name="csrf_token"
                   value="<?= e(csrfToken()) ?>">

            <button class="logout-btn"
                    type="submit">

                Sign out

            </button>

        </form>

    </div>

</aside>
