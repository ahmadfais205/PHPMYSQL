<?php
session_start();
session_destroy();

header("Location: login.php");
exit;
?>
<div class="header">

    <div class="logo">
        <i class="fa-solid fa-book"></i>
        <span>Perpustakaan</span>
    </div>

    <a href="logout.php" class="logout-btn">
        Logout
    </a>

</div>