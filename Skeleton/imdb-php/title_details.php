<?php
session_start();
require_once 'database.php';

$id = $_GET['id'];
$title = getTitle($id);

$apiKey = '552281bb';
$omdbUrl = "http://www.omdbapi.com/?i=$id&apikey=$apiKey";

$response = file_get_contents($omdbUrl);
$data = json_decode($response, true);

if (isset($data['Response']) && $data['Response'] === 'True' && isset($data['Poster']) && $data['Poster'] !== 'N/A') {
    $imageUrl = $data['Poster'];
    $description = $data['Plot'] ?? 'No description available.';
} else {
    $imageUrl = 'images/movie_not_found.jpg';
    $description = 'Description not available';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="description" content="<?= htmlspecialchars($description) ?>">
    <meta name="keywords" content="<?= htmlspecialchars($title->getOriginalTitle()) ?>, movie, plot, rating, IMDB 2">
    <meta name="author" content="NSLL">
    <meta name="robots" content="index, follow">

    <!--For social media sharing -->
    <meta property="og:title" content="<?= htmlspecialchars($title->getOriginalTitle()) ?> - IMDB 2">
    <meta property="og:description" content="<?= htmlspecialchars($description) ?>">
    <meta property="og:image" content="<?= $imageUrl ?>">
    <meta property="og:url" content="https://your-domain.com/title_details.php?id=<?= urlencode($id) ?>">
    <meta property="og:type" content="video.movie">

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
<div class="container py-5 custom">


    <div class="text-center mt-5 poster">
        <img src="<?= $imageUrl ?>" alt="Poster for <?= htmlspecialchars($title->getOriginalTitle()) ?>" class="img-fluid" style="max-width: 500px;">
    </div>


    <div class="row custom-font">
        <div class="col-md-8 offset-md-2">
            <h1 class="text-center"><?= htmlspecialchars($title->getOriginalTitle()) ?></h1>
            <p class="mt-3"><strong>Description: </strong><?= htmlspecialchars($description) ?></p>

            <p><strong>Year:</strong> <?= $title->getStartYear() ?></p>
            <p><strong>End Year:</strong> <?= $title->getEndYear() ?></p>
            <p><strong>Rating:</strong> <?= $title->getRating() ?></p>
            <p><strong>Votes:</strong> <?= $title->getVotes() ?></p>



        </div>
    </div>
</div>

 <?php
    $pdo = openConnection();
    $stmt = $pdo->prepare("
    SELECT comments.content, comments.created_at, users.username
    FROM comments
    JOIN users ON comments.user_id = users.id
    WHERE comments.title_id = :title_id
    ORDER BY comments.created_at DESC
");
    $stmt->execute(['title_id' => $id]);
    $comments = $stmt->fetchAll();
    ?>

    <div class="container py-5 comments">
        <h3>Comments</h3>

        <?php foreach ($comments as $comment): ?>
            <div class="card mb-3">
                <div class="card-body comment-card">
                    <h5 class="card-title"><?= htmlspecialchars($comment['username']) ?></h5>
                    <h6 class="card-subtitle mb-2 text-muted"><?= htmlspecialchars($comment['created_at']) ?></h6>
                    <p class="card-text"><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
                </div>
            </div>
        <?php endforeach; ?>

        <?php if (isset($_SESSION['user_id'])): ?>
            <form class = "comment-box" method="POST" action="post_comment.php">
                <input type="hidden" name="title_id" value="<?= htmlspecialchars($id) ?>">
                <div class="mb-3">
                    <label for="content" class="form-label">Leave a comment:</label>
                    <textarea class="form-control" name="content" id="content" rows="3" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary post-comment">Post Comment</button>
            </form>
        <?php else: ?>
            <p><a href="login.php">Log in</a> to post a comment.</p>
        <?php endif; ?>
    </div>

</div>

<div class="row copyright">
    <footer>
        <p>&copy; 2025 NSLL. All rights reserved.</p>
    </footer>
</div>


</body>
</html>


