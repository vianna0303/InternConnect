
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


    <span class="menu-heading">

        WORKSPACE

    </span>


    <!-- Role-based navigation -->

    <nav>

        <a class="nav-link <?= $page === 'dashboard' ? 'active' : '' ?>"
           href="index.php?page=dashboard">

            Overview

        </a>


        <!-- Student navigation -->

        <?php if ($_SESSION['role'] === 'student'): ?>

            <a class="nav-link <?= $page === 'student-profile' ? 'active' : '' ?>"
               href="index.php?page=student-profile">

                My Profile

            </a>

        <?php endif; ?>


        <!-- Host Organisation navigation -->

        <?php if ($_SESSION['role'] === 'organisation'): ?>

            <a class="nav-link <?= $page === 'organisation-profile' ? 'active' : '' ?>"
               href="index.php?page=organisation-profile">

                Organisation Profile

            </a>

        <?php endif; ?>

    </nav>


    <!-- Sidebar bottom section -->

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
