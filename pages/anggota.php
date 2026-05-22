<?php

$koneksi = mysqli_connect("localhost","root","","perpustakaan");

if(!$koneksi){
    die("Koneksi gagal");
}

if(isset($_POST['simpan'])){

    $kode   = $_POST['kode_anggota'];
    $nama   = $_POST['nama_anggota'];
    $alamat = $_POST['alamat_anggota'];

    mysqli_query($koneksi,"
        INSERT INTO anggota
        VALUES(
            '$kode',
            '$nama',
            '$alamat'
        )
    ");

    echo "
    <script>
        alert('Data anggota berhasil disimpan');
        window.location='index.php?page=anggota';
    </script>
    ";
}

// HAPUS DATA
if(isset($_GET['hapus'])){

    mysqli_query($koneksi,"
        DELETE FROM anggota
        WHERE kode_anggota='$_GET[hapus]'
    ");

    echo "
    <script>
        alert('Data berhasil dihapus');
        window.location='index.php?page=anggota';
    </script>
    ";
}
?>

<div class="container">

    <!-- FORM -->
    <div class="card">

        <h1 class="judul">
            Data Anggota
        </h1>

        <form method="POST">

            <!-- ROW 1 -->
            <div class="row">

                <div class="col">
                    <label>Kode Anggota</label>

                    <input 
                        type="text"
                        name="kode_anggota"
                        placeholder="Masukkan kode anggota"
                        required
                    >
                </div>

                <div class="col">
                    <label>Nama Anggota</label>

                    <input 
                        type="text"
                        name="nama_anggota"
                        placeholder="Masukkan nama anggota"
                        required
                    >
                </div>

            </div>

            <!-- ROW 2 -->
            <div class="row">

                <div class="col-full">

                    <label>Alamat Anggota</label>

                    <input 
                        type="text"
                        name="alamat_anggota"
                        placeholder="Masukkan alamat anggota"
                        required
                    >

                </div>

            </div>

            <!-- BUTTON -->
            <button 
                type="submit"
                name="simpan"
                class="btn-simpan"
            >
                💾 Simpan Anggota
            </button>

        </form>

    </div>

    <!-- TABEL -->
    <div class="card-table">

        <table>

            <tr>

                <th>Kode Anggota</th>
                <th>Nama Anggota</th>
                <th>Alamat</th>
                <th>Aksi</th>

            </tr>

            <?php
            $query = mysqli_query($koneksi,"
                SELECT * FROM anggota
                ORDER BY kode_anggota DESC
            ");

            while($data = mysqli_fetch_array($query)){
            ?>

            <tr>

                <td>
                    <?= $data['kode_anggota']; ?>
                </td>

                <td>
                    <?= $data['nama_anggota']; ?>
                </td>

                <td>
                    <?= $data['alamat_anggota']; ?>
                </td>

                <td>

                    <a 
                        href="?page=anggota&hapus=<?= $data['kode_anggota']; ?>"
                        class="btn-hapus"
                        onclick="return confirm('Yakin hapus data?')"
                    >
                        Hapus
                    </a>

                </td>

            </tr>

            <?php } ?>

        </table>

    </div>

</div>

<style>

.container{
    padding:20px;
    padding-bottom:120px;
}

/* CARD */
.card{
    background:white;
    padding:25px;
    border-radius:20px;
    margin-bottom:25px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

.card-table{
    background:white;
    padding:25px;
    border-radius:20px;
    box-shadow:0 2px 10px rgba(0,0,0,0.1);
}

/* JUDUL */
.judul{
    text-align:center;
    font-size:55px;
    margin-bottom:40px;
    color:black;
}

/* ROW */
.row{
    display:flex;
    gap:20px;
    margin-bottom:25px;
}

.col{
    width:50%;
}

.col-full{
    width:100%;
}

/* LABEL */
label{
    display:block;
    margin-bottom:10px;
    font-weight:bold;
    font-size:18px;
    text-align:center;
}

/* INPUT */
input{
    width:100%;
    padding:18px;
    border:1px solid #ccc;
    border-radius:10px;
    font-size:16px;
}

/* BUTTON */
.btn-simpan{
    width:100%;
    padding:18px;
    background:#0b6b3a;
    color:white;
    border:none;
    border-radius:10px;
    font-size:20px;
    font-weight:bold;
    cursor:pointer;
}

.btn-simpan:hover{
    background:#09552f;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

table th{
    background:#0b6b3a;
    color:white;
    padding:18px;
    font-size:18px;
}

table td{
    padding:15px;
    border-bottom:1px solid #ddd;
    text-align:center;
    font-size:15px;
}

/* BUTTON HAPUS */
.btn-hapus{
    background:red;
    color:white;
    padding:10px 15px;
    border-radius:8px;
    text-decoration:none;
    font-weight:bold;
}

.btn-hapus:hover{
    background:darkred;
}

</style>