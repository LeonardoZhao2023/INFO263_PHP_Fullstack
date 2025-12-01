<?php
session_start();
require 'connection.php';
require 'database.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username_or_email = trim($_POST['username_or_email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username_or_email === '') {
        $errors[] = "Username or email is required.";
    }
    if ($password === '') {
        $errors[] = "Password is required.";
    }

    if (empty($errors)) {
        try {
            $pdo = openConnection();

            $stmt = $pdo->prepare("SELECT id, username, email, password_hash, is_admin FROM users WHERE username = :ue OR email = :ue");
            $stmt->execute(['ue' => $username_or_email]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password_hash'])) {
                // Password matches - log user in
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['is_admin'] = $user['is_admin'];

                // Redirect to homepage or profile
                header("Location: index.php");
                exit;
            } else {
                $errors[] = "Invalid username/email or password.";
            }
        } catch (PDOException $e) {
            $errors[] = "Database error: " . htmlspecialchars($e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="css/style.css" rel="stylesheet">
    <link href="objects/title.css" rel="stylesheet">

</head>

<body>
    <?php
    include_once 'navigation.php';
    if (!empty($errors)) {
        echo '<ul class="error-list">';
        foreach ($errors as $error) {
            echo '<li>' . htmlspecialchars($error) . '</li>';
        }
        echo '</ul>';
    }
    ?>
    <div class="container py-5 registration">

        <form method="POST" action="login.php">
            <label>
                Username or Email:<br>
                <input type="text" name="username_or_email" value="<?= htmlspecialchars($_POST['username_or_email'] ?? '') ?>">
            </label><br><br>
            <label>
                Password:<br>
                <input type="password" name="password">
            </label><br><br>
            <button type="submit">Login</button>
        </form>


    </div>
    <div class="row copyright">
        <footer>
            <p>&copy; 2025 NSLL. All rights reserved.</p>
        </footer>
    </div>


</body>
</html>

