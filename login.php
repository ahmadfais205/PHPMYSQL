<?php
session_start();
require_once "koneksi.php";

/* LOGIN */
if(isset($_POST['login'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($koneksi,
    "SELECT * FROM user
    WHERE username='$username'
    AND password='$password'");

    if(mysqli_num_rows($query) > 0){

        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;

        header("Location: index.php");
        exit;

    }else{
        $error = "Username atau Password salah!";
    }
}

/* REGISTER */
if(isset($_POST['register'])){

    $username = $_POST['username'];
    $password = $_POST['password'];

    $cek = mysqli_query($koneksi,
    "SELECT * FROM user
    WHERE username='$username'");

    if(mysqli_num_rows($cek) > 0){

        $error = "Username sudah digunakan!";

    }else{

        mysqli_query($koneksi,
        "INSERT INTO user VALUES(
            null,
            '$username',
            '$password'
        )");

        $success = "Akun berhasil dibuat!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>

<meta charset="UTF-8">
<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Login Perpustakaan</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#ece9e9;
    height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;
}

.login-container{
    width:100%;
    display:flex;
    justify-content:center;
    align-items:center;
}

.login-box{
    width:400px;
    background:white;
    padding:40px;
    border-radius:25px;

    box-shadow:0 5px 20px rgba(0,0,0,0.1);
}

.logo{
    text-align:center;
    margin-bottom:30px;
}

.logo i{
    font-size:70px;
    color:#0b6b3a;
    margin-bottom:15px;
}

.logo h1{
    color:#0b6b3a;
    margin-bottom:5px;
}

.logo p{
    color:#666;
}

.form{
    display:none;
}

.form.active{
    display:block;
}

.form h2{
    text-align:center;
    margin-bottom:25px;
    color:#0b6b3a;
}

.input-box{
    background:#f3f3f3;
    border-radius:15px;
    padding:15px;
    margin-bottom:20px;

    display:flex;
    align-items:center;
}

.input-box i{
    color:#0b6b3a;
    margin-right:10px;
}

.input-box input{
    width:100%;
    border:none;
    background:none;
    outline:none;
    font-size:16px;
}

button{
    width:100%;
    padding:15px;
    border:none;
    border-radius:15px;

    background:#0b6b3a;
    color:white;

    font-size:16px;
    cursor:pointer;

    transition:0.3s;
}

button:hover{
    background:#09592f;
}

.form p{
    text-align:center;
    margin-top:20px;
    color:#666;
}

.form span{
    color:#0b6b3a;
    font-weight:bold;
    cursor:pointer;
}

.alert{
    padding:12px;
    border-radius:10px;
    margin-bottom:20px;
    text-align:center;
}

.error{
    background:#ffdede;
    color:#b10000;
}

.success{
    background:#ddffdf;
    color:#007a12;
}

</style>

</head>
<body>

<div class="login-container">

    <div class="login-box">

        <div class="logo">

            <i class="fa-solid fa-book"></i>

            <h1>Perpustakaan</h1>

            <p>Sistem Informasi Perpustakaan</p>

        </div>

        <?php if(isset($error)){ ?>
            <div class="alert error">
                <?= $error ?>
            </div>
        <?php } ?>

        <?php if(isset($success)){ ?>
            <div class="alert success">
                <?= $success ?>
            </div>
        <?php } ?>

        <!-- LOGIN -->
        <form method="POST"
        id="loginForm"
        class="form active">

            <h2>Login</h2>

            <div class="input-box">

                <i class="fa-solid fa-user"></i>

                <input type="text"
                name="username"
                placeholder="Username"
                required>

            </div>

            <div class="input-box">

                <i class="fa-solid fa-lock"></i>

                <input type="password"
                name="password"
                placeholder="Password"
                required>

            </div>

            <button type="submit"
            name="login">

                Masuk

            </button>

            <p>
                Belum punya akun?
                <span onclick="showRegister()">
                    Daftar
                </span>
            </p>

        </form>

        <!-- REGISTER -->
        <form method="POST"
        id="registerForm"
        class="form">

            <h2>Register</h2>

            <div class="input-box">

                <i class="fa-solid fa-user"></i>

                <input type="text"
                name="username"
                placeholder="Username"
                required>

            </div>

            <div class="input-box">

                <i class="fa-solid fa-lock"></i>

                <input type="password"
                name="password"
                placeholder="Password"
                required>

            </div>

            <button type="submit"
            name="register">

                Daftar

            </button>

            <p>
                Sudah punya akun?
                <span onclick="showLogin()">
                    Login
                </span>
            </p>

        </form>

    </div>

</div>

<script>

function showRegister(){

    document
    .getElementById('loginForm')
    .classList.remove('active');

    document
    .getElementById('registerForm')
    .classList.add('active');
}

function showLogin(){

    document
    .getElementById('registerForm')
    .classList.remove('active');

    document
    .getElementById('loginForm')
    .classList.add('active');
}

</script>

</body>
</html>