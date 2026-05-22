<?php

$koneksi = mysqli_connect("localhost","root","","perpustakaan");

if(!$koneksi){
    die("Koneksi gagal");
}
/* =========================
   SIMPAN DATA
========================= */
if (isset($_POST['simpan'])) {

    $kode_buku   = $_POST['kode_buku'];
    $nama_buku   = $_POST['nama_buku'];
    $pengarang   = $_POST['pengarang'];
    $tahun_terbit = $_POST['tahun_terbit'];

    mysqli_query($koneksi, "
        INSERT INTO buku 
        (kode_buku, nama_buku, pengarang, tahun_terbit)
        VALUES
        ('$kode_buku','$nama_buku','$pengarang','$tahun_terbit')
    ");

    echo "
    <script>
        alert('Data buku berhasil disimpan');
        window.location='index.php?page=buku';
    </script>
    ";
}

/* =========================
   HAPUS DATA
========================= */
if(isset($_GET['hapus'])){

    $hapus = $_GET['hapus'];

    mysqli_query($koneksi,"DELETE FROM buku WHERE kode_buku='$hapus'");

    echo "
    <script>
        alert('Data berhasil dihapus');
        window.location='index.php?page=buku';
    </script>
    ";
}

/* =========================
   TAMPIL DATA
========================= */
$data = mysqli_query($koneksi,"SELECT * FROM buku ORDER BY kode_buku DESC");

?>

<style>

.container-buku{
    background: #f5f5f5;
    padding: 30px;
    border-radius: 20px;
    margin: 20px;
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

.hapus:hover{
    background: darkred;
}

/* RESPONSIVE */
@media(max-width: 768px){

    .row{
        flex-direction: column;
    }

    .judul{
        font-size: 40px;
    }

}

</style>

<div class="container-buku">

    <div class="judul">
        Data Buku
    </div>

    <form method="POST">

        <!-- BARIS 1 -->
        <div class="row">

            <div class="col">
                <label>Kode Buku</label>
                <input type="text"
                       name="kode_buku"
                       class="input"
                       placeholder="Masukkan kode buku"
                       required>
            </div>

            <div class="col">
                <label>Nama Buku</label>
                <input type="text"
                       name="nama_buku"
                       class="input"
                       placeholder="Masukkan nama buku"
                       required>
            </div>

        </div>

        <!-- BARIS 2 -->
        <div class="row">

            <div class="col">
                <label>Pengarang</label>
                <input type="text"
                       name="pengarang"
                       class="input"
                       placeholder="Masukkan nama pengarang"
                       required>
            </div>

            <div class="col">
                <label>Tahun Terbit</label>
                <input type="number"
                       name="tahun_terbit"
                       class="input"
                       placeholder="Masukkan tahun terbit"
                       required>
            </div>

        </div>

        <button type="submit" name="simpan" class="btn">
            💾 Simpan Buku
        </button>

    </form>

    <!-- TABEL DATA -->
    <table class="table">

        <tr>
            <th>Kode Buku</th>
            <th>Nama Buku</th>
            <th>Pengarang</th>
            <th>Tahun</th>
            <th>Aksi</th>
        </tr>

        <?php while($d = mysqli_fetch_array($data)) { ?>

        <tr>
            <td><?= $d['kode_buku']; ?></td>
            <td><?= $d['nama_buku']; ?></td>
            <td><?= $d['pengarang']; ?></td>
            <td><?= $d['tahun_terbit']; ?></td>
            <td>
                <a class="hapus"
                   href="index.php?page=buku&hapus=<?= $d['kode_buku']; ?>">
                   Hapus
                </a>
            </td>
        </tr>

        <?php } ?>

    </table>

</div>