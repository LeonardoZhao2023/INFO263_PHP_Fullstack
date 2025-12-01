<?php

session_start();
require_once 'database.php';

function getTitlesByGenre($genreId, $limit, $offset)
{
    try {
        $db = openConnection();
        $query = "SELECT t.tconst as id, t.primaryTitle as primary_title, t.originalTitle as original_title, 
                     t.startYear as start_year, t.endYear as end_year, 
                     r.averageRating as rating, r.numVotes as votes
              FROM title_basics_trim t
              JOIN title_ratings_trim r on r.tconst = t.tconst
              JOIN title_genre tg on tg.tconst = t.tconst
              WHERE tg.genre_id = :genre_id
              LIMIT :limit OFFSET :offset";

        $stmt = $db->prepare($query);

        $stmt->bindParam(':genre_id', $genreId, PDO::PARAM_INT);
        $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();

        $titles = $stmt->fetchAll(PDO::FETCH_CLASS | PDO::FETCH_PROPS_LATE, 'Title');
        return $titles;
    } catch (PDOException $e) {
        die($e->getMessage());
    }
}


function getGenreName($genreId)
{
    try {
        $db = openConnection();
        $query = "SELECT genre_name FROM genres WHERE genre_id = :genre_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':genre_id', $genreId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['genre_name'];
    } catch (PDOException $e) {
        die($e->getMessage());
    }
}

function getTotalTitlesCount($genreId)
{
    try {
        $db = openConnection();
        $query = "SELECT COUNT(*) as total FROM title_genre tg WHERE tg.genre_id = :genre_id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':genre_id', $genreId, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    } catch (PDOException $e) {
        die($e->getMessage());
    }
}

$genreId = $_GET['genre_id'];
$genreName = getGenreName($genreId);

// Pagination settings
$limit = 10;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

$titles = getTitlesByGenre($genreId, $limit, $offset);
$totalTitles = getTotalTitlesCount($genreId);
$totalPages = ceil($totalTitles / $limit);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- serach engine-->
    <meta charset="UTF-8">
    <meta name="description" content="Browse movies by genre on IMDB 2. To discover ratings, reviews, and details for your favorite films.">
    <meta name="keywords" content="movies, genres, IMDB, ratings, reviews, film database">
    <!-- serach engine-->

    <title>IMDB 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.7.2/css/fontawesome.min.css" integrity="sha256-TBe0l9PhFaVR3DwHmA2jQbUf1y6yQ22RBgJKKkNkC50=" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Sigmar+One&display=swap" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="objects/title.css" rel="stylesheet">

</head>
<body style="margin: 0; padding: 0;">
<main role="main" class="container-fluid" style="padding: 0; margin-bottom: 0;">
    <?php include_once 'navigation.php'; ?>

        <h1 class="text-center" style="margin-top: 20px;"><?= htmlspecialchars($genreName) ?></h1>
        <div class="card-container">
            <?php foreach ($titles as $title): ?>
                <div class="card-wrapper">
                    <a class="col-md-2 card-link" href="title_details.php?id=<?= $title->getID() ?>">
                        <?= $title->toHtml(); ?>
                    </a>
                </div>

            <?php endforeach; ?>

        </div>



        <!-- Pagination Section -->
        <nav aria-label="Page navigation">
            <ul class="pagination justify-content-center">
                <li class="page-item <?= $page == 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?genre_id=<?= $genreId ?>&page=1">First</a>
                </li>
                <li class="page-item <?= $page == 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?genre_id=<?= $genreId ?>&page=<?= $page - 1 ?>">
                        <span aria-hidden="true">&laquo;</span>
                        <span class="sr-only"</span>
                    </a>
                </li>

                <?php
                $pageStart = max(1, $page - 2);
                $pageEnd = min($totalPages, $page + 2);

                for ($i = $pageStart; $i <= $pageEnd; $i++):
                    ?>
                    <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                        <a class="page-link" href="?genre_id=<?= $genreId ?>&page=<?= $i ?>"><?= $i ?></a>
                    </li>
                <?php endfor; ?>

                <li class="page-item <?= $page == $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="?genre_id=<?= $genreId ?>&page=<?= $page + 1 ?>">
                        <span aria-hidden="true">&raquo;</span>
                        <span class="sr-only"</span>
                    </a>
                </li>
                <li class="page-item <?= $page == $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="?genre_id=<?= $genreId ?>&page=<?= $totalPages ?>">Last</a>
                </li>
            </ul>
        </nav>

    </div>

    <div class="row copyright">
        <footer>
            <p>&copy; 2025 NSLL. All rights reserved.</p>
        </footer>
    </div>

</main>

</body>
</html>
