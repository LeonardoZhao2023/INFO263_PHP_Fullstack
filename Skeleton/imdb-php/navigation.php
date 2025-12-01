<nav class="navbar navbar-expand-lg bg-yellow-500" style="width:100%;">
    <a class="navbar-brand p-2" href="index.php" style="margin-left: 15px">
        IMDb
        <img src="images/2.png" width = "20" height = "20" class = "d-inline-block" style="vertical-align: middle; margin-top: -4px;" alt="Film Icon">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarText" aria-controls="navbarText" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarText">
        <ul class="navbar-nav mr-auto">
            <li class="nav-item active">
                <a class="nav-link" href="titles.php">TITLES</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="genres.php">GENRES</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="people.php">PEOPLE</a>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto">
            <?php if (isset($_SESSION['user_id'])): ?>
                <li class="nav-item">
                    <a class="nav-link" href="profile.php">MY ACCOUNT</a> 
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="logout.php">LOG OUT</a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="login.php">LOG IN</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" style="margin-right: 15px;" href="register.php">REGISTER</a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</nav>
