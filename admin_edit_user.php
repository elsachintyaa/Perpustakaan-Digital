<?php
include 'config.php';
session_start();
if (!isset($_SESSION['admin'])) { header("Location: index.php"); exit; }

$id = mysqli_real_escape_string($conn, $_GET['id']);
$query = mysqli_query($conn, "SELECT * FROM user WHERE id = '$id'");
$data = mysqli_fetch_array($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="css/admin.css">
    <title>Edit Pengguna | Pustakara</title>
</head>
<body style="display: flex; justify-content: center; align-items: center; min-height: 100vh; background: #f8fafc; padding: 20px;">
    <div class="modal-content" style="display: block; width: 450px; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1);">
        <h2 style="color: #3d2b1f; margin-bottom: 20px;">Edit Pengguna</h2>
        
        <form action="proses_edit_user.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

            <div class="form-group" style="margin-bottom: 15px;">
                <label>Username</label>
                <input type="text" name="username" value="<?php echo $data['username']; ?>" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #e2d2c1;">
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label>Email</label>
                <input type="email" name="email" value="<?php echo $data['email']; ?>" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #e2d2c1;">
            </div>

            <div class="form-group" style="margin-bottom: 15px;">
                <label>NISN</label>
                <input type="text" name="NISN" value="<?php echo $data['NISN']; ?>" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #e2d2c1;">
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                <div>
                    <label>Role</label>
                    <select name="role" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #e2d2c1;">
                        <option value="user" <?php if($data['role']=='user') echo 'selected'; ?>>User</option>
                        <option value="admin" <?php if($data['role']=='admin') echo 'selected'; ?>>Admin</option>
                    </select>
                </div>
                <div>
                    <label>Status</label>
                    <select name="status" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #e2d2c1;">
                        <option value="aktif" <?php if($data['status']=='aktif') echo 'selected'; ?>>Aktif</option>
                        <option value="suspend" <?php if($data['status']=='suspend') echo 'selected'; ?>>Suspend</option>
                    </select>
                </div>
            </div>

            <button type="submit" name="update" class="btn-submit" style="width: 100%; padding: 12px; background: #3d2b1f; color: white; border: none; border-radius: 10px; font-weight: bold; cursor: pointer;">Simpan Perubahan</button>
            <center><a href="admin_manajemen_user.php" style="display:block; margin-top:15px; color:#888; text-decoration:none;">Batal</a></center>
        </form>
    </div>
</body>
</html>