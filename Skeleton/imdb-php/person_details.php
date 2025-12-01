<?php
require_once 'database.php';

$id = $_GET['id'];
$person = getPerson($id);
$knownForTitles = getKnownForTitles($id);


$apiKey = '0e101a44e634fad2018fae6e92df8195';

// TMDb find URL for person by IMDb nconst
$tmdbUrl = "https://api.themoviedb.org/3/find/$id?api_key=$apiKey&external_source=imdb_id";

$response = file_get_contents($tmdbUrl);
$data = json_decode($response, true);

if (!empty($data['person_results'])) {
    $personData = $data['person_results'][0];
    $imageUrl = !empty($personData['profile_path'])
        ? "https://image.tmdb.org/t/p/w500" . $personData['profile_path']
        : 'images/person_not_found.jpg';
    $name = $personData['name'] ?? 'Unknown';
} else {
    $imageUrl = 'images/person_not_found.jpg';
    $name = 'Unknown';
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="keywords" content="<?= htmlspecialchars($person->getName()) ?>, actors, actresses, film people, cast, crew">
    <meta name="author" content="NSLL">
    <meta name="robots" content="index, follow">

    <!--For social media sharing -->
    <meta property="og:name" content="<?= htmlspecialchars($person->getName()) ?> - IMDB 2">
    <meta property="og:professions" content="<?= htmlspecialchars($person->getPrimaryProfession()) ?>">
    <meta property="og:birth" content="<?= htmlspecialchars($person->getDOB()) ?>">
    <meta property="og:death" content="<?= htmlspecialchars($person->getDeathYear()) ?>">

    <title>IMDB 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.7.2/css/fontawesome.min.css" integrity="sha256-TBe0l9PhFaVR3DwHmA2jQbUf1y6yQ22RBgJKKkNkC50=" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Sigmar+One&display=swap" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="objects/title.css" rel="stylesheet">
</head>

<?php include_once("navigation.php"); ?>

<body>
<div class="container py-5 custom" style="min-height: 100vh;">


    <div class="text-center mt-5 poster">
        <img src="<?= $imageUrl ?>" alt="movie poster" class="img-fluid" style="max-width: 500px;">
    </div>


    <div class="row custom-font person-details-container">
        <div class="col-md-8 offset-md-2">
            <h1 class="text-center"><?= htmlspecialchars($person->getName()) ?></h1>

            <p><strong>Profession:</strong> <?=$person->getPrimaryProfession()?></p>
            <p><strong>Date of Birth:</strong> <?=$person->getDOB()?></p>
            <p><strong>Death Year</strong> <?=$person->getDeathYear()?></p>
            <p><strong>Known for: </strong></p>
            <ul class="known-for">
                <?php foreach ($knownForTitles as $title): ?>
                    <li>
                        <a href="title_details.php?id=<?= htmlspecialchars($title['tconst']) ?>">
                            <?= htmlspecialchars($title['primaryTitle']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>

        </div>
    </div>

</div>
<div class="row copyright">
    <footer>
        <p>&copy; 2025 NSLL. All rights reserved.</p>
    </footer>
</div>


</body>
</html>


