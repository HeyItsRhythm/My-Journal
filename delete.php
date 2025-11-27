<?php 
require "db.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$tableName = preg_replace("/[^a-zA-Z0-9_]/", "", $_SESSION['username']);

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $pdo->prepare("DELETE FROM `$tableName` WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();

    header('Location: diary.php');
    exit;
} else {
    echo "No ID specified for deletion.";
}

?>