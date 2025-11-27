<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$localhost = "localhost";
$username = "root";
$password = "";
$db   = "diary";

try {
    $pdo = new PDO("mysql:host=$localhost;port=3307;dbname=$db", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Only proceed if username exists and is not empty
    if (isset($_SESSION['username']) && !empty($_SESSION['username'])) {

        $tableName = preg_replace("/[^a-zA-Z0-9_]/", "", $_SESSION['username']);

        if ($tableName !== "") {

            $sql = "CREATE TABLE IF NOT EXISTS `$tableName` (
                id INT AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                date DATE NOT NULL,
                messege TEXT NOT NULL,
                image VARCHAR(255) NOT NULL
            )";

            $pdo->exec($sql);
        }
    }

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
