<?php
include 'config.php';

if (isset($_POST['submit'])) {
    $nisn     = mysqli_real_escape_string($conn, $_POST['NISN']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // Enkripsi password
    $role     = $_POST['role'];

    // Query sesuai kolom di database Ndoro
    $sql = "INSERT INTO user (NISN, username, email, password, role, status) 
            VALUES ('$nisn', '$username', '$email', '$password', '$role', 'aktif')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('User berhasil didaftarkan!'); window.location='admin_manajemen_user.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>