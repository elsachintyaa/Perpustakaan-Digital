<?php
include 'config.php';

if (isset($_POST['update'])) {
    $id       = $_POST['id'];
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email    = mysqli_real_escape_string($conn, $_POST['email']);
    $nisn     = mysqli_real_escape_string($conn, $_POST['NISN']);
    $role     = $_POST['role'];
    $status   = $_POST['status'];

    $query = "UPDATE user SET 
              username='$username', 
              email='$email', 
              NISN='$nisn', 
              role='$role', 
              status='$status' 
              WHERE id='$id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Data user diperbarui!'); window.location='admin_manajemen_user.php';</script>";
    } else {
        echo "Gagal: " . mysqli_error($conn);
    }
}
?>