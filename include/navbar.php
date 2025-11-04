<nav class="navbar navbar-expand-lg bg-dark" data-bs-theme="dark">
    <div class="container">
        <a href="index.php" class="navbar-brand">Questionnaire</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-controls="nav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0">

                <?php if ($user->is_loggedin() != "") { ?>
                    <li class="nav-item">
                        <a href="addquestion.php" class="nav-link">Add Question</a>
                    </li>
                    <li class="nav-item">
                        <a href="profile.php" class="nav-link">Profile</a>
                    </li>
                    <li class="nav-item">
                        <a href="logout.php?logout=true" class="nav-link">Logout</a>
                    </li>
                <?php } else if (!$user->is_loggedin()) { ?>
                    <li class="nav-item">
                        <a href="login.php" class="nav-link">Login</a>
                    </li>
                <?php } ?>


            </ul>
        </div>
    </div>
</nav>