<?php
session_start();

if(!isset($_SESSION['login'])){
    header("Location: login.php");
    exit;
}

date_default_timezone_set('Asia/Jakarta');

$page = isset($_GET['page'])
? $_GET['page']
: 'beranda';
?>

<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Perpustakaan</title>

    <link rel="stylesheet" href="assets/style.css">

    <link rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

</head>
<body>

<!-- HEADER -->
<div class="header">

    <div class="logo">
        <i class="fa-solid fa-book"></i>
        <span>Perpustakaan</span>
    </div>

    <div class="header-right">

        <div class="time">
            <h2 id="clock"></h2>
            <p id="date"></p>
        </div>
    </div>

</div>

<!-- CONTENT -->
<div id="content">

<?php include "pages/beranda.php"; ?>

</div>

<!-- MENU -->
<div class="menu">

    <a href="#" onclick="loadPage('beranda.php')">
        <i class="fa-solid fa-house"></i>
        <span>Beranda</span>
    </a>

    <a href="#" onclick="loadPage('anggota.php')">
        <i class="fa-solid fa-user"></i>
        <span>Anggota</span>
    </a>

    <a href="#" onclick="loadPage('buku.php')">
        <i class="fa-solid fa-book"></i>
        <span>Buku</span>
    </a>

    <a href="#" onclick="loadPage('peminjam.php')">
        <i class="fa-solid fa-right-left"></i>
        <span>Pinjaman</span>
    </a>

    <a href="logout.php">
        <i class="fa-solid fa-right-from-bracket"></i>
        <span>Logout</span>
    </a>

</div>

<script src="assets/script.js"></script>

</body>
</html>