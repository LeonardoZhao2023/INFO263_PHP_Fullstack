<?php
session_start();
require_once 'connection.php';
require_once 'database.php';


if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$pdo = openConnection();

$stmt = $pdo->prepare("SELECT username, email FROM users WHERE id = :id");
$stmt->execute(['id' => $user_id]);
$user = $stmt->fetch();

if (!$user) {
    echo "User not found.";
    exit();
}

$stmt = $pdo->prepare("
    SELECT comments.content, comments.created_at, comments.title_id, title_basics_trim.primaryTitle AS title_name
    FROM comments
    JOIN title_basics_trim ON comments.title_id = title_basics_trim.tconst
    WHERE comments.user_id = :user_id
    ORDER BY comments.created_at DESC
");



$stmt->execute(['user_id' => $user_id]);
$comments = $stmt->fetchAll();
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - <?= htmlspecialchars($user['username']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.7.2/css/fontawesome.min.css" integrity="sha256-TBe0l9PhFaVR3DwHmA2jQbUf1y6yQ22RBgJKKkNkC50=" crossorigin="anonymous">
    <link href="https://fonts.googleapis.com/css2?family=Sigmar+One&display=swap" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <link href="objects/title.css" rel="stylesheet">
</head>
<body>

<?php
include_once "navigation.php";
?>

<div class="container py-5 profile-box">


    <div class="mb-4 profile-info">
        <p><strong>Username:</strong> <?= htmlspecialchars($user['username']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($user['email']) ?></p>
    </div>

    <h2>Your Comments</h2>
    <?php if (count($comments) > 0): ?>
        <ul class="list-group profile-comment">
            <?php foreach ($comments as $comment): ?>
                <li class="list-group-item comment-item">
                    <p><?= nl2br(htmlspecialchars($comment['content'])) ?></p>
                    <small class="text-muted">
                        On <a href="title_details.php?id=<?= urlencode($comment['title_id']) ?>">Title #<?= htmlspecialchars($comment['title_name']) ?></a> -
                        <?= date("F j, Y, g:i a", strtotime($comment['created_at'])) ?>
                    </small>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>You haven't posted any comments yet.</p>
    <?php endif; ?>
</div>

<div class="row copyright">
    <footer>
        <p>&copy; 2025 NSLL. All rights reserved.</p>
    </footer>
</div>


</body>
</html>
