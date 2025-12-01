<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="description" content="Browse and explore movie and series information with IMDB 2. Search titles, view ratings, and more.">
    <meta name="keywords" content="movies, tv shows, series, IMDB 2, film database, ratings, actors">
    <meta name="author" content="NSLL">

    <title>IMDB 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.7.2/css/fontawesome.min.css" integrity="sha256-TBe0l9PhFaVR3DwHmA2jQbUf1y6yQ22RBgJKKkNkC50=" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Sigmar+One&display=swap" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="objects/title.css" rel="stylesheet">

</head>
<body>
<main role="main" class="container-fluid">
    <?php
    include_once 'navigation.php';
    include_once 'database.php';

    // Create API link
    $path_parts = explode("/", $_SERVER['REQUEST_URI']);
    array_pop($path_parts);
    $path = implode("/", $path_parts);
    $base_url = 'http://' . $_SERVER['SERVER_NAME'] . ':' . $_SERVER['SERVER_PORT'] . $path;
    $api_link = $base_url . "/api.php";

    if (isset($_GET["id"]) and !empty($_GET["id"])) {
        $id = $_GET["id"];
    }
    else {
        if (isset($_GET['offset']) and !empty($_GET['offset'])) {
            $offset = $_GET["offset"];
        } else {
            $offset = 0;
        }

        if (isset($_GET['limit']) and !empty($_GET['limit'])) {
            $limit = $_GET["limit"];
        } else {
            $limit = 12;
        }

        $title = $_GET["title"] ?? null;


        $count = getTitleCount($title);
        $titles = getTitles($offset, $limit, $title);
    }
    ?>

    <?php if (!isset($_GET["id"])): ?>
        <h1 id="title_count" class="text-center mt-2"><?= $count ?> Titles</h1>

        <form method="get" action="search.php" class="row align-middle align-items-center py-2">
            <div class="offset-2 col-7">
                <input id="search-input" class="form-control" type="text" name="search-term" placeholder="Search for a Film, Series..." />
            </div>
            <div class="col-2 d-grid">
                <button type="submit" class="btn btn-warning">Search</button>
            </div>
        </form>

        <!-- HIDDEN API link. This can be captured by JavaScript to manipulate the HTML. -->
        <a id="api-link" href="<?= $api_link ?>" hidden>API link</a>
        <div class="card-container">
            <?php foreach ($titles as $title): ?>
                <div class="card-wrapper">
                    <a href="title_details.php?id=<?= $title->getId() ?>" class="card-link">
                        <?= $title->toHtml(); ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>


    <?php else: ?>

    
<!-- not used anymore-->
    <?php
    $title = getTitle($id);
    ?>
    <div class="container m-2">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <h2><?= $title->getOriginalTitle() ?></h2>
                <?= $title->toHtml() ?>
            </div>
        </div>

    <?php endif; ?>


        <div class="row copyright">
            <footer>
                <p>&copy; 2025 NSLL. All rights reserved.</p>
            </footer>
        </div>
</main>

<!-- JS scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.7.2/js/all.min.js" integrity="sha256-BAR0H3Qu2PCfoVr6CtZrcnbK3VKenmUF9C6IqgsNsNU=" crossorigin="anonymous"></script>
<script src="js/titles.js"></script>
</body>
</html>
