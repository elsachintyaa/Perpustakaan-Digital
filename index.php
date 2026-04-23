<?php
ob_start(); // Mencegah error redirect
include 'config.php';
session_start();

$message = "";

// PROSES REGISTER
if(isset($_POST['register_submit'])){
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $nisn = mysqli_real_escape_string($conn, $_POST['nisn']); // Tambahan NISN
    $password = md5($_POST['password']);
    $role = $_POST['user_type'];

    // Cek apakah email atau NISN sudah terdaftar
    $check = mysqli_query($conn, "SELECT * FROM user WHERE email='$email' OR NISN='$nisn'");
    if(mysqli_num_rows($check) > 0){
        $message = "Email atau NISN sudah terdaftar!";
    } else {
        // Masukkan NISN ke query (Pastikan nama kolom di DB adalah NISN)
        mysqli_query($conn, "INSERT INTO user (username, email, NISN, password, user_type) VALUES ('$username', '$email', '$nisn', '$password', '$role')");
        $message = "Registrasi Berhasil! Silakan Login.";
    }
}

// PROSES LOGIN
if(isset($_POST['login_submit'])){
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = md5($_POST['password']);
    $role = $_POST['user_type'];

    $result = mysqli_query($conn, "SELECT * FROM user WHERE email='$email' AND password='$password' AND user_type='$role'");
    
    if(mysqli_num_rows($result) > 0){
        $row = mysqli_fetch_assoc($result);
        if($row['user_type'] == 'admin'){
            $_SESSION['admin'] = $row['username'];
            header('Location: admin_dashboard.php');
            exit();
        } else {
            $_SESSION['user'] = $row['username'];
            header('Location: user_dashboard.php');
            exit();
        }
    } else {
        $message = "Email, Password, atau Role salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pustakara Semesta Sterida</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <header>
        <h2 class="logo">Logo</h2>
        <nav class="navigation">
            <a href="#">Home</a>
            <a href="#">About</a>
            <a href="#">Services</a>
            <a href="#">Contact</a>
            <button class="btnLogin-popup">Login</button>
        </nav>
    </header>

<div class="wrapper" id="mainWrapper" style="transition: min-height 0.3s ease;">
    <span class="icon-close"><ion-icon name="close"></ion-icon></span>

    <div class="form-box login">
        <h2>Login</h2>
        <?php if($message != "") echo "<p style='color:#fff; font-size:12px; text-align:center; margin-bottom:10px;'>$message</p>"; ?>
        <form action="" method="POST">
            <div class="input-box">
                <span class="icon"><ion-icon name="mail"></ion-icon></span>
                <input type="email" name="email" required>
                <label>Email</label>
            </div>
            <div class="input-box">
                <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
                <input type="password" name="password" required>
                <label>Password</label>
            </div>
            
            <div class="role-select-box">
                <label>Masuk Sebagai</label>
                <select name="user_type" class="role-selection" required>
                    <option value="" disabled selected>Pilih</option>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <button type="submit" name="login_submit" class="btn">Login</button>
            <div class="login-register">
                <p>Don't have an account? <a href="#" class="register-link" onclick="adjustHeight(true)">Register</a></p>
            </div>
        </form>
    </div>

    <div class="form-box register" style="padding: 20px 40px;">
        <h2 style="margin-bottom: -10px;">Registration</h2>
        <form action="" method="POST">
            <div class="input-box" style="margin: 20px 0;">
                <span class="icon"><ion-icon name="person"></ion-icon></span>
                <input type="text" name="username" required>
                <label>Username</label>
            </div>
            <div class="input-box" style="margin: 20px 0;">
                <span class="icon"><ion-icon name="card"></ion-icon></span>
                <input type="text" name="nisn" required>
                <label>NISN</label>
            </div>
            <div class="input-box" style="margin: 20px 0;">
                <span class="icon"><ion-icon name="mail"></ion-icon></span>
                <input type="email" name="email" required>
                <label>Email</label>
            </div>
            <div class="input-box" style="margin: 20px 0;">
                <span class="icon"><ion-icon name="lock-closed"></ion-icon></span>
                <input type="password" name="password" required>
                <label>Password</label>
            </div>

            <div class="role-select-box" style="margin-bottom: 10px;">
                <label>Daftar Sebagai</label>
                <select name="user_type" class="role-selection" required>
                    <option value="" disabled selected>Pilih</option>
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                </select>
            </div>

            <button type="submit" name="register_submit" class="btn">Register</button>
            <div class="login-register">
                <p>Already have an account? <a href="#" class="login-link" onclick="adjustHeight(false)">Login</a></p>
            </div>
        </form>
    </div>
</div>

<script>
    function adjustHeight(isRegister) {
        const wrap = document.getElementById('mainWrapper');
        if (isRegister) {
            wrap.style.minHeight = "650px"; // Paksa tinggi naik lewat JS
        } else {
            wrap.style.minHeight = "500px"; // Balikin ke tinggi awal
        }
    }

    // Jika PHP mengirim sinyal sukses register, pastikan tinggi balik normal
    <?php if($register_success) { ?>
        adjustHeight(false);
    <?php } ?>
</script>

    <script src="script.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>