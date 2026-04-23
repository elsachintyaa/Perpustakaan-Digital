<?php
session_start();
if(!isset($_SESSION['admin'])){
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel | Pustakara</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/admin.css">
</head>
<body>

    <div class="sidebar">
        <h2>PUSTAKARA</h2>
        <nav>
            <a href="admin_dashboard.php" class="nav-item active">
                <i class="fas fa-th-large"></i> Dashboard
            </a>
            <a href="admin_manajemen_user.php" class="nav-item">
                <i class="fas fa-users"></i> Manajemen User
            </a>
            <a href="admin_manajemen_buku.php" class="nav-item">
                <i class="fas fa-book"></i> Manajemen Buku
            </a>
            <a href="admin_peminjaman.php" class="nav-item">
                <i class="fas fa-exchange-alt"></i> Peminjaman
            </a>
            <a href="admin_laporan.php" class="nav-item">
                <i class="fas fa-file-alt"></i> Laporan
            </a>
            <a href="admin_pengaturan.php" class="nav-item">
                <i class="fas fa-cog"></i> Pengaturan
            </a>
            <a href="logout.php" class="nav-item logout-style">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </div>

    <div class="main-content">
        <div class="topbar">
            <h3>Overview System</h3>
            <div class="topbar-right">
                <a href="#" class="btn-add">+ Tambah Buku</a>
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search data...">
                </div>
                <i class="far fa-bell" style="font-size: 1.2rem; cursor: pointer; color: #3d2b1f;"></i>
                <img src="https://ui-avatars.com/api/?name=Admin&background=3d2b1f&color=fff" style="width:32px; border-radius:50%;">
            </div>
        </div>

        <div class="content-wrapper">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fcf9f6; color:#3d2b1f;"><i class="fas fa-users"></i></div>
                    <div class="stat-data"><h2>1,240</h2><p>Total Pengguna</p></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fcf9f6; color:#3d2b1f;"><i class="fas fa-book"></i></div>
                    <div class="stat-data"><h2>856</h2><p>Total Buku</p></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fcf9f6; color:#3d2b1f;"><i class="fas fa-hand-holding"></i></div>
                    <div class="stat-data"><h2>42</h2><p>Peminjaman Aktif</p></div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="background:#fee2e2; color:#c0392b;"><i class="fas fa-history"></i></div>
                    <div class="stat-data"><h2>15</h2><p>Keterlambatan</p></div>
                </div>
            </div>

            <div class="chart-card">
                <h4 style="margin-bottom: 20px; color:#3d2b1f;">Aktivitas Peminjaman (7 Hari Terakhir)</h4>
                <div class="chart-placeholder">
                    <div style="width:35px; height:60%; background:#3d2b1f; border-radius:8px 8px 0 0; opacity: 0.8;"></div>
                    <div style="width:35px; height:80%; background:#3d2b1f; border-radius:8px 8px 0 0; opacity: 0.9;"></div>
                    <div style="width:35px; height:45%; background:#d4a373; border-radius:8px 8px 0 0;"></div>
                    <div style="width:35px; height:90%; background:#3d2b1f; border-radius:8px 8px 0 0;"></div>
                    <div style="width:35px; height:70%; background:#3d2b1f; border-radius:8px 8px 0 0; opacity: 0.7;"></div>
                    <div style="width:35px; height:55%; background:#d4a373; border-radius:8px 8px 0 0;"></div>
                    <div style="width:35px; height:85%; background:#3d2b1f; border-radius:8px 8px 0 0;"></div>
                </div>
            </div>

            <div class="table-card">
                <h4 style="margin-bottom: 20px; color:#3d2b1f;">Data Peminjaman Terbaru</h4>
                <table>
                    <thead>
                        <tr>
                            <th>Nama User</th>
                            <th>Judul Buku</th>
                            <th>Pinjam</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Ndoro Putri</td>
                            <td>Laskar Pelangi</td>
                            <td>12 Apr 2026</td>
                            <td>19 Apr 2026</td>
                            <td><span style="color:#3d2b1f; font-weight:600;">Dipinjam</span></td>
                            <td>
                                <i class="fas fa-edit btn-edit" title="Edit"></i>
                                <i class="fas fa-trash btn-delete" title="Hapus"></i>
                            </td>
                        </tr>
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
        const btnAdd = document.querySelector('.btn-add');
        const btnClose = document.getElementById('closeModal');

        btnAdd.addEventListener('click', (e) => {
            e.preventDefault();
            modal.style.display = 'flex';
        });

        btnClose.addEventListener('click', () => {
            modal.style.display = 'none';
        });

        window.addEventListener('click', (e) => {
            if (e.target == modal) {
                modal.style.display = 'none';
            }
        });
    </script>
</body>
</html>