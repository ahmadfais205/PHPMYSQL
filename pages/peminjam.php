<?php

$koneksi = mysqli_connect("localhost","root","","perpustakaan");

if(!$koneksi){
    die("Koneksi gagal");
}

/* =========================
   SIMPAN DATA PEMINJAMAN
========================= */
if(isset($_POST['simpan'])){

    $kode_peminjaman   = $_POST['kode_peminjaman'];
    $kode_anggota      = $_POST['kode_anggota'];
    $kode_buku         = $_POST['kode_buku'];
    $tanggal_peminjaman = $_POST['tanggal_peminjaman'];
    $tanggal_pengembalian = $_POST['tanggal_pengembalian'];

    mysqli_query($koneksi,"
        INSERT INTO peminjam
        (
            kode_peminjaman,
            kode_anggota,
            kode_buku,
            tanggal_peminjaman,
            tanggal_pengembalian,
            status
        )

        VALUES
        (
            '$kode_peminjaman',
            '$kode_anggota',
            '$kode_buku',
            '$tanggal_peminjaman',
            '$tanggal_pengembalian',
            'Dipinjam'
        )
    ");

    echo "
    <script>
        alert('Data peminjaman berhasil disimpan');
        window.location='index.php?page=peminjam';
    </script>
    ";
}

/* =========================
   HAPUS DATA
========================= */
if(isset($_GET['hapus'])){

    $hapus = $_GET['hapus'];

    mysqli_query($koneksi,"
        DELETE FROM peminjam
        WHERE kode_peminjaman='$hapus'
    ");

    echo "
    <script>
        alert('Data berhasil dihapus');
        window.location='index.php?page=peminjam';
    </script>
    ";
}

/* =========================
   UBAH STATUS
========================= */
if(isset($_GET['kembali'])){

    $kembali = $_GET['kembali'];

    mysqli_query($koneksi,"
        UPDATE peminjam
        SET status='Sudah Dikembalikan'
        WHERE kode_peminjaman='$kembali'
    ");

    echo "
    <script>
        alert('Buku berhasil dikembalikan');
        window.location='index.php?page=peminjam';
    </script>
    ";
}

/* =========================
   TAMPIL DATA
========================= */
$data = mysqli_query($koneksi,"
    SELECT * FROM peminjam
    ORDER BY kode_peminjaman DESC
");
?>

<style>

.container-peminjam{
    background: #f5f5f5;
    margin: 20px;
    padding: 30px;
    border-radius: 20px;
    margin-bottom: 120px;
}

.judul{
    text-align: center;
    font-size: 55px;
    font-weight: bold;
    margin-bottom: 40px;
}

.row{
    display: flex;
    gap: 20px;
    margin-bottom: 20px;
}

.col{
    flex: 1;
}

label{
    display: block;
    text-align: center;
    font-weight: bold;
    margin-bottom: 10px;
    font-size: 18px;
}

.input{
    width: 100%;
    padding: 18px;
    border-radius: 15px;
    border: 1px solid #ccc;
    font-size: 18px;
}

.btn{
    width: 100%;
    background: #0b6b3a;
    color: white;
    border: none;
    padding: 18px;
    border-radius: 15px;
    font-size: 22px;
    font-weight: bold;
    cursor: pointer;
    margin-top: 20px;
}

.btn:hover{
    background: #09562f;
}

.table{
    width: 100%;
    margin-top: 40px;
    border-collapse: collapse;
    background: white;
    border-radius: 15px;
    overflow: hidden;
}

.table th{
    background: #0b6b3a;
    color: white;
    padding: 18px;
}

.table td{
    padding: 15px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

.hapus{
    background: red;
    color: white;
    padding: 8px 15px;
    border-radius: 10px;
    text-decoration: none;
}

.kembali{
    background: green;
    color: white;
    padding: 8px 15px;
    border-radius: 10px;
    text-decoration: none;
}

.status{
    background: #c8f7c5;
    color: green;
    padding: 8px 15px;
    border-radius: 20px;
    font-weight: bold;
}

@media(max-width:768px){

    .row{
        flex-direction: column;
    }

    .judul{
        font-size: 40px;
    }

}

</style>

<div class="container-peminjam">

    <div class="judul">
        Data Peminjaman
    </div>

    <form method="POST">

        <!-- BARIS 1 -->
        <div class="row">

            <div class="col">
                <label>Kode Peminjaman</label>
                <input type="text"
                       name="kode_peminjaman"
                       class="input"
                       placeholder="Masukkan kode peminjaman"
                       required>
            </div>

            <div class="col">
                <label>Kode Buku</label>
                <input type="text"
                       name="kode_buku"
                       class="input"
                       placeholder="Masukkan kode buku"
                       required>
            </div>

        </div>

        <!-- BARIS 2 -->
        <div class="row">

            <div class="col">
                <label>Kode Anggota</label>
                <input type="text"
                       name="kode_anggota"
                       class="input"
                       placeholder="Masukkan kode anggota"
                       required>
            </div>

        </div>

        <!-- BARIS 3 -->
        <div class="row">

            <div class="col">
                <label>Tanggal Peminjaman</label>
                <input type="date"
                       name="tanggal_peminjaman"
                       class="input"
                       required>
            </div>

            <div class="col">
                <label>Tanggal Pengembalian</label>
                <input type="date"
                       name="tanggal_pengembalian"
                       class="input"
                       required>
            </div>

        </div>

        <button type="submit" name="simpan" class="btn">
            💾 Simpan Peminjaman
        </button>

    </form>

    <!-- TABEL -->
    <table class="table">

        <tr>
            <th>Kode</th>
            <th>Anggota</th>
            <th>Buku</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php while($d = mysqli_fetch_array($data)) { ?>

        <tr>

            <td><?= $d['kode_peminjaman']; ?></td>
            <td><?= $d['kode_anggota']; ?></td>
            <td><?= $d['kode_buku']; ?></td>
            <td><?= $d['tanggal_peminjaman']; ?></td>
            <td><?= $d['tanggal_pengembalian']; ?></td>

            <td>
                <span class="status">
                    <?= $d['status']; ?>
                </span>
            </td>

            <td>

                <a class="kembali"
                   href="index.php?page=peminjam&kembali=<?= $d['kode_peminjaman']; ?>">
                   Kembali
                </a>

                <a class="hapus"
                   href="index.php?page=peminjam&hapus=<?= $d['kode_peminjaman']; ?>">
                   Hapus
                </a>

            </td>

        </tr>

        <?php } ?>

    </table>

</div>