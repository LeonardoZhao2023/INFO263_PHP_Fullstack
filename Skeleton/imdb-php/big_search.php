<?php
session_start(); // maintains user session
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>IMDB 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.7.2/css/fontawesome.min.css" integrity="sha256-TBe0l9PhFaVR3DwHmA2jQbUf1y6yQ22RBgJKKkNkC50=" crossorigin="anonymous">
    <link href="css/style.css" rel="stylesheet">
    <link href="objects/title.css" rel="stylesheet">

    <meta name="description" content="Search and browse through a collection of movies with detailed information and reviews.">
    <meta name="keywords" content="movies, film database, movie search, IMDB alternative, film info, actors, directors, writers">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

</head>


<?php
include_once 'navigation.php'; //navigation bar
include_once 'database.php'; // stores functions 

if (isset($_GET['search-term'])) {
    $result = big_search($_GET['search-term'], 8);
}

?>

<main role="main" class="container-fluid">
    <?php if (isset($result) && count($result["titles"]) > 0): ?>
        <h2 class="text-center my-4"><?=$result["title_count"] ?> Titles</h2>

        <div class="card-container">
            <?php foreach (array_slice($result["titles"], 0, 8) as $movie): ?>
                <div class="card-wrapper">
                    <a href="title_details.php?id=<?=$movie->getId() ?>" class="card-link">
                        <?=$movie->toHtml(); ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>


        <?php if ($result["title_count"] > 8): ?>
        <div class="text-center my-4" style="padding-bottom: 40px;">
            <a href="search.php?search-term=<?=urlencode($_GET['search-term'])?>" class="btn btn-primary">
                See More Titles
            </a>
        </div>
    <?php endif; ?>

    <?php else: ?>
        <h4 class="text-center">No results found.</h4>
    <?php endif; ?>


    <?php if (isset($result) && $result["people_count"] > 0): ?>
        <h2 class="text-center my-4"><?=$result["people_count"] ?> People</h2>

        <div class="card-container">
            <?php foreach (array_slice($result["people"], 0, 8) as $person): ?>
                <div class="card-wrapper">
                    <a href="person_details.php?id=<?=$person->getId() ?>" class="card-link">
                        <?=$person->toHtml(); ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <?php if ($result["people_count"] > 8): ?>
            <div class="text-center my-4" style="padding-bottom: 40px;">
                <a href="searchPeople.php?search-term=<?=urlencode($_GET['search-term'])?>" class="btn btn-primary">
                    See More People
                </a>
            </div>
        <?php endif; ?>


    <?php else: ?>
        <h4 class="text-center">No results found.</h4>
    <?php endif; ?>


    <div class="row copyright">
        <footer>
            <p>&copy; 2025 NSLL. All rights reserved.</p>
        </footer>
    </div>
</main>