<?php
require "db.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($username) || empty($email) || empty($password)) {
        die("All fields are required.");
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email LIMIT 1");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$user) {
        die("User not found. Create an account first.");
    }

    if ($user['username'] !== $username) {
        die("Username does not match this email.");
    }

    if (!password_verify($password, $user['password'])) {
        die("Incorrect password.");
    }

    $_SESSION['username'] = $user['username'];

    header("Location: diary.php");
    exit;
}

?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" type="text/css" href=".\styles\normalize.css" />
    <link rel="stylesheet" type="text/css" href=".\styles\login.css" />
    <title>Login - My Journal</title>
</head>

<body>
    <nav class="nav">
        <div class="container">
            <div class="nav-layer">
                <div class="nav-brand"><img src="uploads/logo.jpeg" height="40px" width="40px" class="logo" /> My Journal</div>
                <a href="index.php" class="button">Show Entry</a>
            </div>
        </div>
    </nav>

    <main>
        <div class="container">
            <h1 class="entry">Login</h1>

            <form method="POST" action="index.php" class="login-form">
                <div class="form-grp">
                    <label for="username" class="login-form__label">Username:</label>
                    <input type="text" id="username" name="username" class="login-form__input" required />
                </div>
                <div class="form-grp">
                    <label for="email" class="login-form__label">Email:</label>
                    <input type="email" id="email" name="email" class="login-form__input" required />
                </div>

                <div class="form-grp">
                    <label for="password" class="login-form__label">Password:</label>
                    <input type="password" id="password" name="password" class="login-form__input" required />
                </div>

                <div class="login-button-grp">
                    <button type="submit" class="login-form__button">🔓 Login</button>
                    <a href="signup.php" class="login-form__button secondary">📝 Sign Up</a>
                </div>
            </form>
        </div>
    </main>
    <?php require "footer.php" ?>
</body>

</html>