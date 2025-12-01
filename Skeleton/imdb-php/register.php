<?php
session_start();
require 'connection.php';
require 'database.php';

$errors = [];
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if ($username === '') {
        $errors[] = "Username is required.";
    }
    if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "A valid email is required.";
    }
    if ($password === '') {
        $errors[] = "Password is required.";
    }
    if ($password !== $password_confirm) {
        $errors[] = "Passwords do not match.";
    }

    if (empty($errors)) {
        try {
            $pdo = openConnection();

            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = :username OR email = :email");
            $stmt->execute(['username' => $username, 'email' => $email]);
            if ($stmt->fetch()) {
                $errors[] = "Username or email already exists.";
            } else {
                $password_hash = password_hash($password, PASSWORD_DEFAULT);

                $stmt = $pdo->prepare("INSERT INTO users (username, email, password_hash, is_admin) VALUES (:username, :email, :password_hash, 0)");
                $stmt->execute([
                    'username' => $username,
                    'email' => $email,
                    'password_hash' => $password_hash
                ]);

                $success_message = "Registration successful! <a href='login.php'>Log in here</a>.";
            }
        } catch (PDOException $e) {
            $errors[] = "Database error: " . htmlspecialchars($e->getMessage());
        }
    }
}
?>

<!DOCTYPE html>
<html>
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
    echo "<ul class='error-list'>";
    foreach ($errors as $error) {
        echo "<li>" . htmlspecialchars($error) . "</li>";
    }
    echo "</ul>";
}

?>

<?php if ($success_message): ?>
    <div class="alert-success"><?= $success_message ?></div>
<?php endif; ?>


<div class="container py-5 registration">

    <form method="POST" action="register.php">
        <label>Username:<br><input type="text" name="username" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>"></label><br><br>
        <label>Email:<br><input type="email" name="email" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"></label><br><br>
        <label>Password:<br><input type="password" name="password"></label><br><br>
        <label>Confirm Password:<br><input type="password" name="password_confirm"></label><br><br>
        <button type="submit">Register</button>
    </form>

</div>
<div class="row copyright">
    <footer>
        <p>&copy; 2025 NSLL. All rights reserved.</p>
    </footer>
</div>


</body>
</html>
