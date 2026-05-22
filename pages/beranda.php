<?php
include __DIR__ . '/../koneksi.php';

$anggota = mysqli_num_rows(
    mysqli_query($koneksi, "SELECT * FROM anggota")
);

$buku = mysqli_num_rows(
    mysqli_query($koneksi, "SELECT * FROM buku")
);

$peminjaman = mysqli_num_rows(
    mysqli_query($koneksi, "SELECT * FROM peminjam")
);

?>
<!-- CONTENT -->
<div class="content">

    <!-- WELCOME -->
    <div class="welcome-box">

        <div class="welcome-text">
            <h1>Selamat Datang!</h1>
            <p>Sistem Informasi Perpustakaan</p>
        </div>

        <div class="welcome-icon">
            <i class="fa-solid fa-book-open-reader"></i>
        </div>

    </div>
</div>

   <div class="card-container">

    <div class="card-dashboard">
        <h2>ANGGOTA</h2>
        <h1><?= $anggota ?></h1>
        <p>Orang</p>
    </div>

    <div class="card-dashboard">
        <h2>BUKU</h2>
        <h1><?= $buku ?></h1>
        <p>Judul</p>
    </div>

    <div class="card-dashboard">
        <h2>PEMINJAMAN</h2>
        <h1><?= $peminjaman ?></h1>
        <p>Transaksi</p>
    </div>

</div>
</div>

    </div>

</div>