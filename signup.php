<?php
require "db.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $confirm_password = trim($_POST['confirm-password'] ?? '');

    if (empty($username)) {
        $error = "Username is required.";
    } elseif (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (empty($password) || strlen($password) < 6) {
        $error = "Password must be at least 6 characters long.";
    } elseif ($password !== $confirm_password) {
        $error = "Passwords do not match.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);

        if ($stmt->fetch()) {
            $error = "Email already registered. Please login instead.";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);


            try {
                $insert = $pdo->prepare("
                    INSERT INTO users (username, email, password) 
                    VALUES (:username, :email, :password)
                ");
                $insert->execute([
                    ':username' => $username,
                    ':email' => $email,
                    ':password' => $hashed_password
                ]);

                $success = "Account created successfully! Redirecting to login...";
                header("Location: index.php");
                exit;
            } catch (PDOException $e) {
                $error = "An error occurred while creating your account. Please try again.";
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" type="text/css" href=".\styles\normalize.css" />
    <link rel="stylesheet" type="text/css" href=".\styles\login.css" />
    <title>Sign Up - My Journal</title>
</head>

<body>
    <nav class="nav">
        <div class="container">
            <div class="nav-layer">
                <div class="nav-brand"><img src="uploads/logo.jpeg" height="40px" width="40px"
                        class="logo" /> My Journal</div>
                <a href="signup.php" class="button">Show Entry</a>
            </div>
        </div>
    </nav>

    <main>
        <div class="container">
            <h1 class="entry">Sign Up</h1>

            <?php if ($error): ?>
                <div class="error-message"
                    style="background-color: #ffcccc; color: #cc0000; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; border: 1px solid #ff0000;">
                    ❌ <?php echo htmlspecialchars($error); ?>
                </div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="success-message"
                    style="background-color: #ccffcc; color: #008000; padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; border: 1px solid #00cc00;">
                    ✅ <?php echo htmlspecialchars($success); ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="signup.php" class="login-form">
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

                <div class="form-grp">
                    <label for="confirm-password" class="login-form__label">Confirm Password:</label>
                    <input type="password" id="confirm-password" name="confirm-password" class="login-form__input"
                        required />
                </div>

                <div class="login-button-grp">
                    <button type="submit" class="login-form__button">✅ Sign Up</button>
                    <a href="index.php" class="login-form__button secondary">🔓 Back to Login</a>
                </div>
            </form>
        </div>
    </main>

    <?php require "footer.php" ?>
</body>

</html>