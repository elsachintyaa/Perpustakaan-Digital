<?php
include 'config.php';
session_start();

// Proteksi Halaman Admin
if (!isset($_SESSION['admin'])) { 
    header("Location: index.php"); 
    exit; 
}

// FITUR PENCARIAN
$search = "";
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
    // Cari berdasarkan Judul, Penulis, Kategori, atau Penerbit
    $query_str = "SELECT * FROM books WHERE 
                  judul LIKE '%$search%' OR 
                  penulis LIKE '%$search%' OR 
                  kategori LIKE '%$search%' OR
                  penerbit LIKE '%$search%'
                  ORDER BY id_buku DESC";
} else {
    $query_str = "SELECT * FROM books ORDER BY id_buku DESC";
}
$query = mysqli_query($conn, $query_str);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Buku | Pustakara</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

    <div class="sidebar">
        <h2>PUSTAKARA</h2>
        <nav>
            <a href="admin_dashboard.php" class="nav-item"><i class="fas fa-th-large"></i> Dashboard</a>
            <a href="admin_manajemen_user.php" class="nav-item"><i class="fas fa-users"></i> Manajemen User</a>
            <a href="admin_manajemen_buku.php" class="nav-item active"><i class="fas fa-book"></i> Manajemen Buku</a>
            <a href="admin_peminjaman.php" class="nav-item"><i class="fas fa-exchange-alt"></i> Peminjaman</a>
            <a href="logout.php" class="nav-item logout-style"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </nav>
    </div>

    <div class="main-content">
        <div class="topbar">
            <h3>Manajemen Koleksi Buku</h3>
            <div class="topbar-right">
                <button class="btn-add" id="btnBukaModal">+ Tambah Buku</button>
                
                <form action="" method="GET" class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" name="search" placeholder="Cari judul, penulis, kategori..." value="<?php echo htmlspecialchars($search); ?>">
                </form>
                
                <img src="https://ui-avatars.com/api/?name=Admin&background=3d2b1f&color=fff" style="width:35px; border-radius:50%;">
            </div>
        </div>

        <div class="content-wrapper">
            <div class="table-card">
                <table>
                    <thead>
                        <tr>
                            <th width="80px">Cover</th>
                            <th>Info Buku</th>
                            <th>Kategori</th>
                            <th>Penerbit</th>
                            <th>Harga</th> <th>Stok</th>
                            <th width="120px">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        if(mysqli_num_rows($query) > 0) {
                            while ($row = mysqli_fetch_array($query)) { 
                        ?>
                        <tr>
                            <td><img src="img/<?php echo $row['cover']; ?>" class="img-thumbnail" alt="Cover" style="width: 50px; border-radius: 5px;"></td>
                            <td>
                                <strong><?php echo $row['judul']; ?></strong><br>
                                <small style="color: #888;">Oleh: <?php echo $row['penulis']; ?></small>
                            </td>
                            <td><span class="badge-kategori"><?php echo $row['kategori']; ?></span></td>
                            <td><?php echo $row['penerbit']; ?></td>
                            <td style="font-weight: bold; color: #3d2b1f;">
                                Rp <?php echo number_format($row['harga_beli'], 0, ',', '.'); ?>
                            </td>
                            <td><span class="badge-stok"><?php echo $row['stok']; ?> unit</span></td>
                            <td>
                                <div class="action-btns">
                                    <a href="admin_edit_buku.php?id=<?php echo $row['id_buku']; ?>" class="btn-icon btn-edit-bg" title="Edit"><i class="fas fa-edit"></i></a>
                                    <a href="proses_hapus.php?id=<?php echo $row['id_buku']; ?>" class="btn-icon btn-delete-bg" onclick="return confirm('Yakin ingin menghapus buku ini?')" title="Hapus"><i class="fas fa-trash"></i></a>
                                </div>
                            </td>
                        </tr>
                        <?php 
                            } 
                        } else {
                            echo "<tr><td colspan='7' style='text-align:center; padding:20px;'>Data tidak ditemukan.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="modal-overlay" id="modalTambah">
        <div class="modal-content" style="width: 550px;">
            <div class="modal-header">
                <h2>Tambah Buku Baru</h2>
                <span class="close-modal" id="closeModal">&times;</span>
            </div>
            
            <form action="proses_tambah.php" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Judul Buku</label>
                    <input type="text" name="judul" placeholder="Masukkan judul buku" required>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>Penulis</label>
                        <input type="text" name="penulis" placeholder="Nama penulis" required>
                    </div>
                    <div class="form-group">
                        <label>Penerbit</label>
                        <input type="text" name="penerbit" placeholder="Nama penerbit" required>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori" class="role-selection" style="width: 100%; height: 42px; border: 1px solid #e2d2c1; border-radius: 10px; padding: 0 10px;" required>
                            <option value="" disabled selected>Pilih Kategori</option>
                            <option value="Fiksi">Fiksi</option>
                            <option value="Non-Fiksi">Non-Fiksi</option>
                            <option value="Sains">Sains</option>
                            <option value="Sejarah">Sejarah</option>
                            <option value="Teknologi">Teknologi</option>
                            <option value="Komik">Komik</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Stok Buku</label>
                        <input type="number" name="stok" placeholder="Contoh: 10" required>
                    </div>
                </div>

                <div class="form-group">
                    <label>Harga Beli (Rp)</label>
                    <input type="number" name="harga_beli" placeholder="Contoh: 50000" required>
                </div>

                <div class="form-group">
                    <label>Cover Buku</label>
                    <input type="file" name="cover" accept="image/*" required>
                </div>

                <button type="submit" name="submit" class="btn-submit">Simpan ke Katalog</button>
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
            if (event.target == modal) {
                modal.style.display = "none";
            }
        }
    </script>
</body>
</html>