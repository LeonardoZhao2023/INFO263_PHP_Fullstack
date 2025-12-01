<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>IMDB 2</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="css/style.css" rel="stylesheet">
    <link href="objects/title.css" rel="stylesheet">

    <meta name="description" content="Search for actors, directors, and people in film and TV. Discover detailed profiles and filmographies.">
    <meta name="keywords" content="actors, actresses, film people, movie database, cast, crew, filmography, IMDB alternative">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">


</head>


<?php
include_once 'navigation.php';
include_once 'database.php';

$limit = 8;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$searchTerm = $_GET['search-term'] ?? '';
$offset = ($page - 1) * $limit;

$result = null;
if ($searchTerm !== '') {
    $result = searchPeople($searchTerm, $limit, $offset);
}
?>

<main role="main" class="container-fluid">
    <?php if (isset($result) && count($result["movies"]) > 0): ?>
        <h2 class="text-center my-4"><?= htmlspecialchars($result["movies_count"]) ?> People</h2>

        <div class="card-container">
            <?php foreach ($result["movies"] as $person): ?>
                <div class="card-wrapper">
                    <a href="person_details.php?id=<?= htmlspecialchars($person->getId()) ?>" class="card-link">
                        <?= $person->toHtml(); ?>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>

        <?php
        $totalPages = ceil($result["movies_count"] / $limit);
        if ($totalPages > 1): ?>
            <nav aria-label="Page navigation">
                <ul class="pagination justify-content-center">
                    <li class="page-item <?= $page == 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="?search-term=<?= urlencode($searchTerm) ?>&page=1">First</a>
                    </li>
                    <li class="page-item <?= $page == 1 ? 'disabled' : '' ?>">
                        <a class="page-link" href="?search-term=<?= urlencode($searchTerm) ?>&page=<?= max(1, $page - 1) ?>" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                            <span class="sr-only">Previous</span>
                        </a>
                    </li>

                    <?php
                    $pageStart = max(1, $page - 2);
                    $pageEnd = min($totalPages, $page + 2);
                    for ($i = $pageStart; $i <= $pageEnd; $i++): ?>
                        <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                            <a class="page-link" href="?search-term=<?= urlencode($searchTerm) ?>&page=<?= $i ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>

                    <li class="page-item <?= $page == $totalPages ? 'disabled' : '' ?>">
                        <a class="page-link" href="?search-term=<?= urlencode($searchTerm) ?>&page=<?= min($totalPages, $page + 1) ?>" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                            <span class="sr-only">Next</span>
                        </a>
                    </li>
                    <li class="page-item <?= $page == $totalPages ? 'disabled' : '' ?>">
                        <a class="page-link" href="?search-term=<?= urlencode($searchTerm) ?>&page=<?= $totalPages ?>">Last</a>
                    </li>
                </ul>
            </nav>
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
