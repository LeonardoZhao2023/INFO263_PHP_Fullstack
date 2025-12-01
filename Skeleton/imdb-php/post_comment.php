<?php
session_start();
require_once 'database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $title_id = $_POST['title_id'] ?? '';
    $content = trim($_POST['content'] ?? '');

    if ($title_id === '' || $content === '') {
        header("Location: title_details.php?id=" . urlencode($title_id));
        exit;
    }

    try {
        $pdo = openConnection();
        $stmt = $pdo->prepare("INSERT INTO comments (user_id, title_id, content, created_at) VALUES (:user_id, :title_id, :content, datetime('now'))");
        $stmt->execute([
            'user_id' => $user_id,
            'title_id' => $title_id,
            'content' => $content
        ]);
    } catch (PDOException $e) {
    }

    header("Location: title_details.php?id=" . urlencode($title_id));
    exit;
}
?>
