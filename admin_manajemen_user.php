<?php
include 'config.php';
session_start();

// Proteksi halaman: Hanya admin yang boleh masuk
if (!isset($_SESSION['admin'])) { 
    header("Location: index.php"); 
    exit; 
}

// Fitur Pencarian User
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    // Perbaikan: Mencari berdasarkan username, email, atau NISN (sesuai struktur tabel Ndoro)
    $query_str = "SELECT * FROM user WHERE 
                  username LIKE '%$search%' OR 
                  email LIKE '%$search%' OR 
                  NISN LIKE '%$search%'
                  ORDER BY role ASC, username ASC";
} else {
    // Perbaikan: Mengurutkan berdasarkan username (karena kolom 'nama' tidak ada)
    $query_str = "SELECT * FROM user ORDER BY role ASC, username ASC";
}
$query = mysqli_query($conn, $query_str);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User | Pustakara</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
    <style>
        .badge-role { padding: 5px 12px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; text-transform: uppercase; }
        .role-admin { background: #3d2b1f; color: #fff; }
        .role-user { background: #d4a373; color: #fff; }
        
        .status-dot { height: 10px; width: 10px; border-radius: 50%; display: inline-block; margin-right: 5px; }
        .status-aktif { background-color: #28a745; }
        .status-suspend { background-color: #dc3545; }
        
        .user-info-cell { display: flex; align-items: center; gap: 12px; }
        .user-avatar { width: 35px; height: 35px; border-radius: 50%; object-fit: cover; border: 2px solid #e2d2c1; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>PUSTAKARA</h2>
        <nav>
            <a href="admin_dashboard.php" class="nav-item"><i class="fas fa-th-large"></i> Dashboard</a>
            <a href="admin_manajemen_user.php" class="nav-item active"><i class="fas fa-users"></i> Manajemen User</a>
            <a href="admin_manajemen_buku.php" class="nav-item"><i class="fas fa-book"></i> Manajemen Buku</a>
            <a href="admin_peminjaman.php" class="nav-item"><i class="fas fa-exchange-alt"></i> Peminjaman</a>
            <a href="logout.php" class="nav-item logout-style"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="topbar">
            <h3>Daftar Pengguna Sistem</h3>
            <div class="topbar-right">
                <button class="btn-add" id="btnBukaModal">+ Tambah Pengguna</button>
                
                <form action="" method="GET" class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" placeholder="Cari username, email, NISN..." value="<?php echo htmlspecialchars($search); ?>">
                </form>
                
                <img src="https://ui-avatars.com/api/?name=Admin&background=3d2b1f&color=fff" style="width:35px; border-radius:50%;">
            </div>
        </div>

        <div class="content-wrapper">
            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th>IDENTITAS PENGGUNA</th>
                            <th>NISN</th>
                            <th>ROLE</th>
                            <th>STATUS</th>
                            <th width="100px">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if(mysqli_num_rows($query) > 0) {
                            while ($row = mysqli_fetch_array($query)) { 
                        ?>
                        <tr>
                            <td>
                                <div class="user-info-cell">
                                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($row['username']); ?>&background=random" class="user-avatar">
                                    <div>
                                        <strong style="color: #3d2b1f; display: block;"><?php echo $row['username']; ?></strong>
                                        <small style="color: #888;"><?php echo $row['email']; ?></small>
                                    </div>
                                </div>
                            </td>
                            <td style="font-family: monospace; font-size: 0.95rem; color: #555;">
                                <?php echo $row['NISN'] ?: '<span style="color:#ccc;">N/A</span>'; ?>
                            </td>
                            <td>
                                <span class="badge-role <?php echo ($row['role'] == 'admin') ? 'role-admin' : 'role-user'; ?>">
                                    <?php echo $row['role']; ?>
                                </span>
                            </td>
                            <td>
                                <span class="status-dot <?php echo ($row['status'] == 'aktif') ? 'status-aktif' : 'status-suspend'; ?>"></span>
                                <?php echo ucfirst($row['status']); ?>
                            </td>
                            <td>
                                <div class="action-btns">
                                    <a href="admin_edit_user.php?id=<?php echo $row['id']; ?>" class="btn-icon btn-edit-bg" title="Edit User"><i class="fas fa-user-edit"></i></a>
                                    <a href="proses_hapus_user.php?id=<?php echo $row['id']; ?>" class="btn-icon btn-delete-bg" onclick="return confirm('Hapus user ini selamanya?')" title="Hapus User"><i class="fas fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php 
                            } 
                        } else {
                            echo "<tr><td colspan='5' style='text-align:center; padding:30px; color:#888;'>Data pengguna tidak ditemukan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="modalTambah">
        <div class="modal-content" style="width: 500px;">
            <div class="modal-header">
                <h2>Tambah Pengguna Baru</h2>
                <span class="close-modal" id="closeModal">&times;</span>
            </div>
            
            <form action="proses_tambah_user.php" method="POST">
                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" placeholder="Masukkan username" required>
                </div>

                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="contoh@gmail.com" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>NISN (10 Digit)</label>
                        <input type="text" name="NISN" placeholder="Masukkan NISN" maxlength="10">
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" placeholder="Min. 6 karakter" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Role / Peran</label>
                    <select name="role" class="role-selection" style="width: 100%; height: 42px; border: 1px solid #e2d2c1; border-radius: 10px; padding: 0 10px;">
                        <option value="user">Siswa (User)</option>
                        <option value="admin">Petugas (Admin)</option>
                    </select>
                </div>

                <button type="submit" name="submit" class="btn-submit">Daftarkan Pengguna</button>
            </form>
        </div>
    </div>

    <script>
        const modal = document.getElementById('modalTambah');
        const btnBuka = document.getElementById('btnBukaModal');
        const btnTutup = document.getElementById('closeModal');

        btnBuka.onclick = () => modal.style.display = "flex";
        btnTutup.onclick = () => modal.style.display = "none";
        
        window.onclick = (event) => {
            if (event.target == modal) modal.style.display = "none";
        }
    </script>
</body>
</html>