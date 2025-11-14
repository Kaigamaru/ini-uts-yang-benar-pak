<?php
include 'php/koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM produk ORDER BY nama");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Produk Lokal - Desa Wisata Gili Pesona</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        .page-content { padding-top: 100px; }
        h2 { margin-top: 40px; color: #264653; }

        .produk-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .produk-item {
            border: 1px solid #eee;
            border-radius: 10px;
            overflow: hidden;
            background: #fff;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: transform 0.2s ease;
        }

        .produk-item:hover {
            transform: translateY(-5px);
        }

        .produk-img {
            position: relative;
            overflow: hidden;
        }

        .img-wrapper {
            width: 100%;
            height: 220px;
            background-color: #f8f8f8;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .img-wrapper img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .produk-img:hover img {
            transform: scale(1.05);
        }

        .produk-img:hover .produk-overlay {
            opacity: 1;
        }

        .produk-zoom {
            color: #fff;
            font-size: 24px;
        }

        .produk-info {
            padding: 15px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            flex-grow: 1;
        }

        .produk-info h3 {
            font-size: 20px;
            margin-bottom: 8px;
            color: #264653;
        }

        .produk-desc {
            font-size: 14px;
            margin-bottom: 10px;
            color: #666;
        }

        .produk-harga {
            font-weight: bold;
            color: #e76f51;
            margin-bottom: 10px;
        }

        .btn-wa {
            background-color: #2a9d8f;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 14px;
            border-radius: 30px;
            text-decoration: none;
            transition: background 0.2s ease;
            font-weight: bold;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .btn-wa:hover {
            background-color: #21867b;
        }

        .btn-wa i {
            margin-right: 8px;
        }

        .btn-wrapper {
            display: flex;
            justify-content: center;
            margin-top: auto;
            padding: 15px;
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
                    <li class="nav-item"><a class="nav-link px-2 py-1 active" href="produk.php">Local Products</a></li>
                    <li class="nav-item"><a class="nav-link px-2 py-1" href="tentang.php">About Us</a></li>
                    <li class="nav-item"><a class="nav-link px-2 py-1" href="kontak.php">Contact Us</a></li>
                    <li class="nav-item ms-2">
                        <a href="admin/login.html" class="btn btn-sm btn-outline-light px-3">Login Admin</a>
                    </li>
                </ul>
            </div>
        </nav>
    </div>
</header>

<section class="produk-page">
    <div class="container page-content">
        <h2 class="text-center section-title">Produk Lokal Unggulan</h2>
        <p class="section-subtitle text-center">Dukung ekonomi masyarakat lokal dengan membeli produk-produk berkualitas dari Desa Wisata Gili Pesona</p>
        
        <div class="produk-grid">
        <?php
        $produk = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
        while ($p = mysqli_fetch_assoc($produk)):
        ?>
            <div class="produk-item">
                <div>
                    <a href="<?= htmlspecialchars($p['gambar']) ?>" data-lightbox="produk" data-title="<?= htmlspecialchars($p['nama']) ?>" class="produk-img">
                        <div class="img-wrapper">
                            <img src="<?= htmlspecialchars($p['gambar']) ?>" alt="<?= htmlspecialchars($p['nama']) ?>">
                        </div>
                    </a>
                    <div class="produk-info">
                        <h3><?= htmlspecialchars($p['nama']) ?></h3>
                        <p class="produk-desc"><?= htmlspecialchars($p['deskripsi']) ?></p>
                        <p class="produk-harga">Rp <?= number_format($p['harga'], 0, ',', '.') ?></p>
                    </div>
                </div>
                <div class="btn-wrapper">
                    <a href="https://wa.me/6283838481835?text=Halo%20saya%20ingin%20memesan%20<?= urlencode($p['nama']) ?>" class="btn-wa" target="_blank">
                        <i class="fab fa-whatsapp"></i> Pesan Sekarang
                    </a>
                </div>
            </div>
        <?php endwhile; ?>
        </div>
    </div>
</section>

<!-- Footer -->
<footer>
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
                    <a href="https://www.instagram.com/deswita_gilipesona?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://www.tiktok.com/@desawisatagilipesona" target="_blank">
                        <i class="fab fa-tiktok"></i>
                    </a>
                    <a href="https://wa.me/6283838481835" target="_blank">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
