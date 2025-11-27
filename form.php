<?php
require "db.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$tableName = preg_replace("/[^a-zA-Z0-9_]/", "", $_SESSION['username']);
// var_dump($_POST);


if (!empty($_POST)) {
  $title = (string) ($_POST['title'] ?? '');
  $date = (string) ($_POST['date'] ?? '');
  $messege = (string) ($_POST['messege'] ?? '');
  $file = null;

  if (!empty($_FILES['image']) && !empty($_FILES)) {
    if ($_FILES['image']['error'] === 0 && $_FILES['image']['size'] !== 0) {
      move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/uploads/' . $_FILES['image']['name']);
    }
  }
  $file = $_FILES['image']['name'];

  $stmt = $pdo->prepare("INSERT INTO `$tableName` (title, date, messege,image) VALUES (:title, :date, :messege , :image_path)");
  $stmt->bindValue(':title', $title);
  $stmt->bindValue(':date', $date);
  $stmt->bindValue(':messege', $messege);
  $stmt->bindValue(':image_path', $file);
  $result = $stmt->execute();
}

// if ($_SERVER["REQUEST_METHOD"] == "POST") {

//     $title   = $_POST['title'] ?? '';
//     $date    = $_POST['date'] ?? '';
//     $messege = $_POST['messege'] ?? '';

//     if (!empty($title) && !empty($date) && !empty($messege)) {

//         $sql = "INSERT INTO diary_table (title, date, messege) 
//                 VALUES (:title, :date, :messege)";
//         $stmt = $pdo->prepare($sql);

//         $stmt->execute([
//             ':title'   => $title,
//             ':date'    => $date,
//             ':messege' => $messege
//         ]);

//         echo "Diary entry saved!";
//     } else {
//         echo "Please fill all fields";
//     }
// }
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

      <form method="POST" action="form.php" class="entry-form" enctype="multipart/form-data">

        <div class="form-grp">
          <label for="title" class="entry-form__label">Title:</label>
          <input type="text" id="title" name="title" class="entry-form__input" required />
        </div>
        <div class="form-grp">
          <label for="date" class="entry-form__label">Date:</label>
          <input type="date" id="date" name="date" class="entry-form__input" required />
        </div>
        <div class="form-grp">
          <label for="image" class="entry-form__label">Image:</label>
          <input type="file" name="image" class="entry-form__input" required />
        </div>
        <div class="form-grp">
          <label for="messege" class="entry-form__label">Message:</label>
          <textarea id="messege" name="messege" class="entry-form__input_area" rows="16" required></textarea>
        </div>
        <div class="submit">
          
          <button class="entry-form__button">💬 Save</button>
        </div>

      </form>

    </div>
  </main>
  <?php require "footer.php" ?>
</body>

</html>