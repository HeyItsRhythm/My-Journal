<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<footer class="footer">
    <div class="container">
        <h3 class="footer__heading">
            <?php
            if (isset($_SESSION['username']) && !empty($_SESSION['username'])) {
                echo "Welcome, " . ucfirst(strtolower($_SESSION['username'])) . " - let your heart speak today.";
            } else {
                echo "Welcome - let your heart speak today.";
            }
            ?>
        </h3>
        <p class="footer__des">
            <!-- &copy; 2024 Rhythm. All rights reserved. -->
            <!-- Life is a journey, and every entry is a step forward. -->
            <!-- Life is like a diary. you write your own story one day at a time. -->
            “Your journal will stand as a chronicle of your growth, your hopes, your fears, your dreams, your ambitions,
            your sorrows, your serendipities.”
        </p>
    </div>
</footer>