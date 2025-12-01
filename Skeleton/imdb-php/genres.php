<?php
session_start();
require_once 'database.php';
require_once './objects/ArrayValue.php';
require_once './objects/Title.php';

function getGenres() //Gathers all unique genres
{
    try {
        $db = openConnection();
        $query = "SELECT genre_id, genre_name FROM genres";
        $stmt = $db->query($query);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        die($e->getMessage());
    }
}
$genres = getGenres();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- serach engine-->
    <meta charset="UTF-8">
    <meta charset="UTF-8">
    <meta name="description" content="genre details on IMDB 2. ">
    <meta name="keywords" content="movies, genres, IMDB, ratings, reviews">
    <!-- serach engine-->

    <title>Genres</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="css/style.css" rel="stylesheet">
    <link href="objects/title.css" rel="stylesheet">


</head>
<body style="margin: 0; padding: 0;">
<main role="main" class="container-fluid bg-dark text-white" style="padding: 0; margin-bottom: 0; min-height: 80%;">
    <?php include_once 'navigation.php'; ?>

    <div class="container mt-4" style="min-height: 100%;">
        <h1 class="text-center">Genres</h1>
        <div class="row justify-content-center">
            <?php foreach ($genres as $genre): ?> <!--Iterates through the array and turns them into html from the provided tohtml function-->
                <div class="mb-3 d-flex justify-content-center" style="width: 200px;">
                    <a href="genre_details.php?genre_id=<?= $genre['genre_id'] ?>"
                       class="btn btn-primary w-100"
                       style="background-color: #ffc107; border-color: #ffc107; color: #000;">
                        <?= $genre['genre_name'] ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>

    <div class="row copyright">
        <footer>
            <p>&copy; 2025 NSLL. All rights reserved.</p>
        </footer>
    </div>

</main>
</body>




</html>
