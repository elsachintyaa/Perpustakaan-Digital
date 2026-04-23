<?php
session_start();

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User | Pustakara Semesta</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="css/user.css">
</head>
<body>

    <div class="sidebar">
        <h2>PUSTAKARA</h2>
        <nav>
            <a href="#" class="nav-item active">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-book"></i> Katalog Buku
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-bookmark"></i> Peminjaman Saya
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-history"></i> Riwayat
            </a>
            <a href="#" class="nav-item">
                <i class="fas fa-user"></i> Profil
            </a>
            <a href="logout.php" class="nav-item logout-item">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </nav>
    </div>

    <div class="main-content">
        <div class="topbar">
            <h3>Dashboard</h3>
            <div class="topbar-right">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Cari buku favoritmu...">
                </div>
                <i class="far fa-bell" style="font-size: 1.2rem; cursor: pointer;"></i>
                <div class="profile-pic">
                    <img src="https://ui-avatars.com/api/?name=<?php echo $_SESSION['user']; ?>&background=3d2b1f&color=fff" alt="Profile">
                </div>
            </div>
        </div>

        <div class="content-wrapper">
            
            <div class="greeting-card">
                <h1>Halo, <?php echo $_SESSION['user']; ?>! 👋</h1>
                <p>Selamat datang kembali di Semesta Literasimu. Mau baca apa hari ini?</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card blue">
                    <div class="stat-info">
                        <p>Buku Dipinjam</p>
                        <h2>3</h2>
                    </div>
                    <i class="fas fa-book-open"></i>
                </div>
                <div class="stat-card yellow">
                    <div class="stat-info">
                        <p>Peminjaman Aktif</p>
                        <h2>1</h2>
                    </div>
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-card red">
                    <div class="stat-info">
                        <p>Denda Saya</p>
                        <h2>Rp 0</h2>
                    </div>
                    <i class="fas fa-exclamation-circle"></i>
                </div>
                <div class="stat-card green">
                    <div class="stat-info">
                        <p>Total Riwayat</p>
                        <h2>12</h2>
                    </div>
                    <i class="fas fa-check-double"></i>
                </div>
            </div>

            <h3 class="section-title">Rekomendasi Buku Terbaru</h3>
            <div class="book-grid">
                <?php
                include 'config.php'; 
                
                // Mengambil semua data buku, diurutkan dari yang terbaru
                $query = mysqli_query($conn, "SELECT * FROM books ORDER BY id_buku DESC");
                
                while ($data = mysqli_fetch_array($query)) {
                ?>
                <div class="book-card">
                    <img src="img/<?php echo $data['cover']; ?>" class="book-cover">
                    <div class="book-info">
                        <h4><?php echo $data['judul']; ?></h4>
                        <p><?php echo $data['penulis']; ?></p>
                        <p style="font-size: 0.7rem; color: #d4a373;">Stok: <?php echo $data['stok']; ?></p>
                        
                        <div class="action-buttons" style="display: flex; flex-direction: column; gap: 5px; margin-top: 10px;">
                            <button class="btn-action btn-pinjam">Pinjam</button>
                            <button class="btn-action btn-beli">
                                Beli (Rp <?php echo number_format($data['harga_beli'], 0, ',', '.'); ?>)
                            </button>
                        </div>
                    </div>
                </div>
                <?php } ?>
            </div>

            <div class="history-card">
                <h3 class="section-title">Riwayat Peminjaman Terakhir</h3>
                <table>
                    <thead>
                        <tr>
                            <th>Judul Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Laskar Pelangi</td>
                            <td>12 April 2026</td>
                            <td>19 April 2026</td>
                            <td><span class="badge dipinjam">Dipinjam</span></td>
                        </tr>
                        <tr>
                            <td>Filosofi Teras</td>
                            <td>01 April 2026</td>
                            <td>08 April 2026</td>
                            <td><span class="badge selesai">Selesai</span></td>
                        </tr>
                        <tr>
                            <td>Hujan</td>
                            <td>20 Maret 2026</td>
                            <td>27 Maret 2026</td>
                            <td><span class="badge terlambat">Terlambat</span></td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>

</body>
</html>