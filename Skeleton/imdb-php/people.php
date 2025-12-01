<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <!-- serach engine-->
    <meta charset="UTF-8">
    <meta name="description" content="Search for actors, directors, and people in film and TV. Discover detailed profiles and filmographies.">
    <meta name="keywords" content="people, actors, actresses, film people, movie database, cast, crew, filmography, IMDB alternative">


    <!-- serach engine-->

    <title>IMDB 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.7.2/css/fontawesome.min.css" integrity="sha256-TBe0l9PhFaVR3DwHmA2jQbUf1y6yQ22RBgJKKkNkC50=" crossorigin="anonymous">
    <link href="css/style.css" rel="stylesheet">
    <link href="objects/title.css" rel="stylesheet">
</head>

<body>
<main>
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
            $limit = 8;
        }

        $title = $_GET["person"] ?? null;
        $people = getPeople($offset, $limit, $title);
        $count = getPeopleCount($title);
    }
    ?>
    <?php if (!isset($_GET["id"])): ?>

    <h1 id="title_count" class="text-center mt-2"><?= $count ?> People</h1>

    <form method="get" action="searchPeople.php" class="row align-middle align-items-center py-2">
        <div class="offset-2 col-7">
            <input id="search-input" class="form-control" type="text" name="search-term" placeholder="Search for a Person..." />
        </div>
        <div class="col-2 d-grid">
            <button type="submit" class="btn btn-warning">Search</button>
        </div>
    </form>
    <!-- HIDDEN API link. This can be captured by JavaScript to manipulate the HTML. -->
    <a id="api-link" href="<?= $api_link ?>" hidden>API link</a>

        <div class="card-container">
            <?php foreach ($people as $person): ?>
                <div class="card-wrapper">
                    <a href="person_details.php?id=<?= $person->getId() ?>" class="card-link">
                        <?= $person->toHtml(); ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>


    <?php else: ?>

    <?php
    $person = getPerson($id);
    ?>
    <div class="container m-2">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <?= $person->toHtml() ?>
            </div>
        </div>

        <?php endif; ?>

        <div class="row copyright">
            <footer>
                <p>&copy; 2025 NSLL. All rights reserved.</p>
            </footer>
        </div>


</main>

</body>