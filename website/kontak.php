<?php
include 'php/koneksi.php';

// Ambil data kontak dari database
$query = mysqli_query($conn, "SELECT * FROM contact_us LIMIT 1");
$data = mysqli_fetch_assoc($query);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kami - Desa Wisata Gili Pesona</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .page-content {
            padding-top: 100px;
        }
        h2 {
            margin-top: 40px;
            color: #264653;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="fixed-top py-3">
        <div class="container-fluid">
            <nav class="navbar navbar-expand-lg navbar-dark">
                <a class="navbar-brand d-flex align-items-center p-0 me-2" href="index.html">
                    <img src="images/logo.png" alt="Logo" class="logo-header">
                    <span class="text-white ms-2">Deswita Gili Pesona</span>
                </a>
                <button class="navbar-toggler ms-auto" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav align-items-center">
                        <li class="nav-item"><a class="nav-link px-2 py-1" href="index.html">Home</a></li>
                        <li class="nav-item"><a class="nav-link px-2 py-1" href="destinasi.php">Destinations Info</a></li>
                        <li class="nav-item"><a class="nav-link px-2 py-1" href="produk.php">Local Products</a></li>
                        <li class="nav-item"><a class="nav-link px-2 py-1" href="tentang.php">About Us</a></li>
                        <li class="nav-item"><a class="nav-link px-2 py-1 active" href="kontak.php">Contact Us</a></li>
                        <li class="nav-item ms-2">
                            <a href="admin/login.html" class="btn btn-sm btn-outline-light px-3">Login Admin</a>
                        </li>
                    </ul>
                </div>
            </nav>
        </div>
    </header>

    <!-- Kontak Kami Section -->
    <section class="kontak-kami">
        <div class="container page-content">
            <h2 class="text-center section-title">Hubungi Kami</h2>
            <p class="section-subtitle">Silakan hubungi kami untuk informasi lebih lanjut atau jika Anda memiliki pertanyaan</p>
            
            <div class="kontak-grid">
                <div class="kontak-info">
                    <h3>Informasi Kontak</h3>
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <h4>Alamat</h4>
                            <p><?= htmlspecialchars($data['alamat']) ?></p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-phone-alt"></i>
                        <div>
                            <h4>Telepon</h4>
                            <p><?= htmlspecialchars($data['telepon']) ?></p>
                        </div>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <h4>Email</h4>
                            <p><?= htmlspecialchars($data['email']) ?></p>
                        </div>
                    </div>
                    
                    <h3 style="margin-top: 30px;">Media Sosial</h3>
                    <div class="social-media">
                        <?php if ($data['ig']): ?>
                        <a href="<?= htmlspecialchars($data['ig']) ?>" target="_blank">
                            <i class="fab fa-instagram" style="color: #000;"></i>
                        </a>
                        <?php endif; ?>
                        <?php if ($data['tiktok']): ?>
                        <a href="<?= htmlspecialchars($data['tiktok']) ?>" target="_blank">
                            <i class="fab fa-tiktok" style="color: #000;"></i>
                        </a>
                        <?php endif; ?>
                        <?php if ($data['wa']): ?>
                        <a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $data['wa']) ?>" target="_blank">
                            <i class="fab fa-whatsapp" style="color: #000;"></i>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="mt-5">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-col">
                    <img src="images/logo.png" alt="Logo Gili Pesona" class="footer-logo">
                    <p>Deswita Gili Pesona Banyubiru adalah destinasi wisata di Banyubiru, Semarang, yang menggabungkan wisata pendidikan, keindahan alam, dan budaya.</p>
                </div>
                <div class="footer-col">
                    <h4>Link Cepat</h4>
                    <ul>
                        <li><a href="index.html">Home</a></li>
                        <li><a href="destinasi.php">Info Destinasi</a></li>
                        <li><a href="produk.php">Produk Lokal</a></li>
                        <li><a href="tentang.php">Tentang Kami</a></li>
                        <li><a href="kontak.php">Kontak</a></li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Kontak Kami</h4>
                    <ul class="kontak">
                        <li><i class="fas fa-map-marker-alt"></i> Jrakah, Kebonsari, Kebondowo, Banyubiru, Semarang Regency, Central Java 50664</li>
                        <li><i class="fas fa-phone"></i> (0298) 6053358</li>
                        <li><i class="fas fa-envelope"></i> kebondowo@gmail.com</li>
                    </ul>
                </div>
                <div class="footer-col">
                    <h4>Media Sosial</h4>
                    <div class="social-media">
                        <a href="https://www.instagram.com/deswita_gilipesona" target="_blank"><i class="fab fa-instagram"></i></a>
                        <a href="https://www.tiktok.com/@desawisatagilipesona" target="_blank"><i class="fab fa-tiktok"></i></a>
                        <a href="https://wa.me/6283838481835" target="_blank"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
