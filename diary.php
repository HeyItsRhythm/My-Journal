<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link rel="stylesheet" type="text/css" href=".\styles\styles.css" />
    <title>Rhythm's Diary</title>
</head>

<body>
    <nav class="nav">
        <div class="container">
            <div class="nav-layer">
                <div class="nav-brand"><img src="uploads/logo.jpeg" height="40px" width="40px" class="logo" /> My
                    Journal</div>
                <a href="form.php" class="button">New Entry</a>

            </div>
        </div>
    </nav>
    <main>
        <div class="container">
            <h1 class="entry">Entries</h1>

            <?php require "view.php" ?>

        </div>
    </main>
    <?php require "footer.php" ?>
</body>

</html>