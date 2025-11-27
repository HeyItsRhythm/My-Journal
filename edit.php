<?php

require "db.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$tableName = preg_replace("/[^a-zA-Z0-9_]/", "", $_SESSION['username']);

if (!empty($_GET['id'])) {
    $id = (int) $_GET['id'];

    $stmt = $pdo->prepare("SELECT * FROM `$tableName` WHERE id = :id");
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);
    $stmt->execute();
    $entry = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$entry) {
        echo "Entry not found.";
        exit;
    }
    if (!empty($_POST)) {

    $title = $_POST['title'] ?? '';
    $date = $_POST['date'] ?? '';
    $messege = $_POST['messege'] ?? '';

    // Default = old image
    $imageToSave = $entry['image'];

    // Check if new image given
    if (!empty($_FILES['image']['name']) && $_FILES['image']['error'] === 0) {

        $newImage = $_FILES['image']['name'];
        $target = __DIR__ . '/uploads/' . $newImage;

        move_uploaded_file($_FILES['image']['tmp_name'], $target);

        // Save new image name
        $imageToSave = $newImage;
    }

    // Update query
    $stmt = $pdo->prepare("UPDATE `$tableName`
                           SET title = :title, date = :date, messege = :messege, image = :image_path 
                           WHERE id = :id");

    $stmt->bindValue(':title', $title);
    $stmt->bindValue(':date', $date);
    $stmt->bindValue(':messege', $messege);
    $stmt->bindValue(':image_path', $imageToSave);
    $stmt->bindValue(':id', $id, PDO::PARAM_INT);

    if ($stmt->execute()) {
        header("Location: diary.php");
        exit;
    } else {
        echo "Failed to update entry.";
    }
}
} else {
    echo "No entry ID provided.";
    exit;
}


?>



<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" type="text/css" href=".\styles\normalize.css" />
    <link rel="stylesheet" type="text/css" href=".\styles\styles.css" />
    <title>Diary</title>
</head>

<body>
    <nav class="nav">
        <div class="container">
            <div class="nav-layer">
                <div class="nav-brand"><img src="uploads/logo.jpeg" height="40px" width="40px" class="logo" /> My
                    Journal</div>
                <a href="diary.php" class="button">Show Entry</a>
            </div>
        </div>
    </nav>
    <main>
        <div class="container">
            <h1 class="entry">New Entry</h1>

            <form method="POST" action="edit.php?id=<?php echo $entry['id']; ?>" enctype="multipart/form-data">


                <div class="form-grp">
                    <label for="title" class="entry-form__label">Title:</label>
                    <input type="text" id="title" name="title" class="entry-form__input"
                        value="<?php echo $entry['title']; ?>" required />
                </div>
                <div class="form-grp">
                    <label for="date" class="entry-form__label">Date:</label>
                    <input type="date" id="date" name="date" class="entry-form__input"
                        value="<?php echo $entry['date']; ?>" required />
                </div>
                <div class="form-grp">
                    <label for="image" class="entry-form__label">Current Image (Upload new to replace):</label>
                    <img src="uploads/<?php echo $entry['image']; ?>" width="120">
                    <input type="file" name="image" class="entry-form__input" />
                    <!-- <p>Current Image:</p> -->
                </div>
                <div class="form-grp">
                    <label for="messege" class="entry-form__label">Message:</label>
                    <textarea id="messege" name="messege" class="entry-form__input_area" rows="16"
                        required><?php echo $entry['messege']; ?></textarea>
                </div>
                <div class="submit">

                    <button class="entry-form__button">Update</button>
                </div>

            </form>

        </div>
    </main>
    <?php require "footer.php" ?>
</body>

</html>