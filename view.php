<?php
require "db.php";
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$tableName = preg_replace("/[^a-zA-Z0-9_]/", "", $_SESSION['username']);
date_default_timezone_set('Asia/Kolkata');

$perpage = 2;
$page = (int) ($_GET['page'] ?? 1);
// calculate how many entries in one page
$offset = ($page - 1) * $perpage;

$stmtCount = $pdo->prepare('SELECT COUNT(*) AS `count` FROM entries');
$stmtCount->execute();
$countResult = $stmtCount->fetch(PDO::FETCH_ASSOC);
$totalEntries = (int) $countResult['count'];
$totalPages = (int) ceil($totalEntries / $perpage);

$stmt = $pdo->prepare("SELECT * FROM `$tableName` ORDER BY `date` DESC ,`id` DESC LIMIT :perpage OFFSET :offset");
$stmt->bindValue('perpage', (int) $perpage, PDO::PARAM_INT);
$stmt->bindValue('offset', (int) $offset, PDO::PARAM_INT);
$stmt->execute();
$result = $stmt->fetchAll(PDO::FETCH_ASSOC);
// var_dump($result);
// if (!$result) {
//     echo "Data Can not fetch";
// }

?>

<?php foreach ($result as $results): ?>
    <div class="card">
        <div class="card__image">
            <img class="card___image" src="uploads/<?php echo $results['image']; ?>" height="60px" width="60px" />
        </div>
        <div class="card__des">
            <div class="card__des__time"><?php echo date("d/m/Y", strtotime($results['date'])); ?></div>
            <h2 class="card__heading"><?php echo $results['title']; ?></h2>
            <p class="card__para">
                <?php echo nl2br($results['messege']); ?>
            </p>

            <div class="card__actions">
                <a href="edit.php?id=<?php echo $results['id']; ?> " class="button_edit">Edit</a>
                <a href="delete.php?id=<?php echo $results['id']; ?>" class="button_delete"
                    onclick="return confirm('Are you sure you want to delete this entry?');">Delete</a>
            </div>


        </div>
    </div>
<?php endforeach; ?>

<ul class="pagination">
    <?php if ($totalPages > 1): ?>
        <?php if ($page > 1): ?>

            <li class="pagination__li"><a href="diary.php?<?php echo http_build_query(['page' => max(1, $page - 1)]); ?>"
                    class="pagination__arrow">
                    < </a>
            </li>
        <?php endif; ?>
        <?php for ($x = 1; $x <= $totalPages; $x++): ?>

            <li class="pagination__li"><a href="diary.php?<?php echo http_build_query(['page' => $x]) ?>"
                    class="pagination__link pagination__link--active"><?php echo $x ?></a></li>
        <?php endfor; ?>
        <?php if ($page < $totalPages): ?>
            <li class="pagination__li"><a
                    href="diary.php?<?php echo http_build_query(['page' => min($totalPages, $page + 1)]); ?>"
                    class="pagination__arrow">></a></li>
        <?php endif; ?>
    <?php endif; ?>

</ul>