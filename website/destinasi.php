<?php
include 'php/koneksi.php';
$data = mysqli_query($conn, "SELECT * FROM destinasi ORDER BY kategori");
$paket = mysqli_query($conn, "SELECT * FROM paket_wisata ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Destinasi Wisata</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <link rel="stylesheet" href="css/style.css">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet"/>
    <style>
        .page-content {
            padding-top: 200px;
        }

        h2 {
            margin-top: 40px;
            color: #264653;
        }

        .scrolling-wrapper {
            display: flex;
            flex-wrap: nowrap;
            overflow-x: auto;
            gap: 1rem;
            padding-bottom: 10px;
            scrollbar-width: thin;
            scrollbar-color: #ccc transparent;
        }

        .scrolling-wrapper::-webkit-scrollbar {
            height: 8px;
        }

        .scrolling-wrapper::-webkit-scrollbar-thumb {
            background: #ccc;
            border-radius: 10px;
        }

        .card {
            min-width: 300px;
            max-width: 300px;
            flex: 0 0 auto;
        }

        .card-img-top {
            width: 100%;
            height: 180px;
            object-fit: cover;
            object-position: center;
            border-radius: 5px;
            transition: 0.3s ease;
        }

        .card-img-top:hover {
            transform: scale(1.03);
        }

        .card-media {
          width: 100%;
          height: 180px;
          object-fit: cover;
          border-radius: 5px;
          display: block;
        }

        .card video.card-media {
          object-fit: cover;
          height: 180px;
        }
        
        .scrolling-wrapper {
          overflow-y: hidden;
        }

        .card.paket-card {
          border: 1px solid #ccc;
          border-radius: 10px;
          padding: 15px;
          background-color: #fff;
          height: 100%;
        }

        .card.paket-card ul {
          padding-left: 20px;
        }

        .card.paket-card ul li {
          margin-bottom: 6px;
        }

        .langkah-nomor {
            color: #2a9d8f;
        }

        .btn-pesan {
            background-color: #2a9d8f;
            border: none;
            color: #fff;
        }

        .btn-pesan:hover {
            background-color: #247c77;
            color: #fff;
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
          <li class="nav-item"><a class="nav-link" href="index.html">Home</a></li>
          <li class="nav-item"><a class="nav-link active" href="destinasi.php">Destinations Info</a></li>
          <li class="nav-item"><a class="nav-link" href="produk.php">Local Products</a></li>
          <li class="nav-item"><a class="nav-link" href="tentang.php">About Us</a></li>
          <li class="nav-item"><a class="nav-link" href="kontak.php">Contact Us</a></li>
          <li class="nav-item ms-2">
            <a href="admin/login.html" class="btn btn-sm btn-outline-light px-3">Login Admin</a>
          </li>
        </ul>
      </div>
    </nav>
  </div>
</header>

<!-- Konten -->
<div class="container page-content">
  <h1 class="text-center section-title mb-5">Destinasi Wisata</h1>
  <?php
    $kategori_sebelumnya=''; $pertama=true;
    while($d=mysqli_fetch_assoc($data)):
      if($d['kategori']!=$kategori_sebelumnya){
          if(!$pertama) echo '</div>';
          echo "<h2>{$d['kategori']}</h2><div class='scrolling-wrapper mb-4'>";
          $kategori_sebelumnya=$d['kategori'];
          $pertama=false;
      }
  ?>
    <div class="card shadow-sm">
      <?php if ($d['video']): ?>
        <video class="card-media" controls>
          <source src="<?= htmlspecialchars($d['video']) ?>">
          Browser tidak mendukung video.
        </video>
      <?php else: ?>
        <a href="<?= htmlspecialchars($d['gambar']) ?>" data-lightbox="destinasi" data-title="<?= htmlspecialchars($d['nama']) ?>">
          <img src="<?= htmlspecialchars($d['gambar']) ?>" class="card-media" alt="<?= htmlspecialchars($d['nama']) ?>">
        </a>
      <?php endif; ?>
      <div class="card-body">
        <h5 class="card-title"><?= htmlspecialchars($d['nama']) ?></h5>
        <p class="card-text"><?= htmlspecialchars($d['deskripsi']) ?></p>
      </div>
    </div>
  <?php endwhile; if(!$pertama) echo '</div>'; ?>
</div>

<!-- Paket Wisata -->
<section id="paket-wisata" class="container py-5">
  <h2 class="text-center mb-4">Macam‑macam Paket Wisata</h2>
  <div class="row justify-content-center">
    <?php
    $paket = mysqli_query($conn, "SELECT * FROM paket_wisata ORDER BY id DESC");
    if (!$paket) {
      echo "<p class='text-danger'>Gagal mengambil data paket: " . mysqli_error($conn) . "</p>";
    } else {
      while ($p = mysqli_fetch_assoc($paket)):
    ?>
    <div class="col-md-6 col-lg-4 mb-4">
      <div class="card paket-card shadow-sm d-flex flex-column">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title"><?= htmlspecialchars($p['nama']) ?></h5>
          <div class="card-text">
            <ul class="mb-3">
              <?php
                $baris = explode("\n", $p['deskripsi'] . "\n" . $p['harga']);
                foreach ($baris as $item) {
                  $item = trim($item);
                  if (!empty($item)) {
                    echo "<li>" . htmlspecialchars($item) . "</li>";
                  }
                }
              ?>
            </ul>
          </div>
          <a href="https://wa.me/6283838481835?text=Halo%20saya%20ingin%20memesan%20<?= urlencode($p['nama']) ?>"
             class="btn btn-pesan mt-auto w-100" target="_blank">
            <i class="fab fa-whatsapp"></i> Pesan Sekarang
          </a>
        </div>
      </div>
    </div>
    <?php endwhile; } ?>
  </div>
</section>

<!-- Cara Pemesanan -->
<section id="cara-booking" class="container py-5">
  <h2 class="text-center mb-4">Cara Pemesanan</h2>
  <div class="row gy-4 justify-content-center">
    <?php for ($i = 1; $i <= 5; $i++): ?>
    <div class="col-md-6 col-lg-4">
      <div class="card shadow-sm h-100">
        <div class="card-body d-flex align-items-start">
          <div class="me-3 display-6 fw-bold langkah-nomor"><?= $i ?></div>
          <div>
            <h5 class="card-title mb-1"><?= ['Hubungi CS', 'Pilih Paket', 'Isi Form', 'Bayar DP', 'Pelunasan'][$i - 1] ?></h5>
            <p class="mb-0">
              <?= [
                'Chat WhatsApp ke <a href="https://wa.me/6283838481835" target="_blank">0838-3848-1835</a>',
                'Sesuaikan dengan kebutuhan wisata Anda',
                'Lengkapi data pemesanan via WhatsApp',
                'Transfer sesuai invoice dari admin',
                'Lakukan saat kegiatan (Cash/QRIS/Transfer)'
              ][$i - 1] ?>
            </p>
          </div>
        </div>
      </div>
    </div>
    <?php endfor; ?>
  </div>

  <div class="text-center mt-5">
    <h4>Siap Berpetualang di Gili Pesona?</h4>
    <p class="mb-4">Nikmati pengalaman wisata alam, edukasi, dan budaya yang seru dan tak terlupakan bersama keluarga, teman, atau komunitas Anda!</p>
    <a href="https://wa.me/6283838481835?text=Halo%20saya%20ingin%20booking%20paket%20wisata%20di%20Deswita%20Gili%20Pesona" target="_blank" class="btn btn-pesan btn-lg">
      <i class="fab fa-whatsapp"></i> Pesan Sekarang
    </a>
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
          <li><i class="fas fa-map-marker-alt"></i> Jrakah, Kebonsari, Kebondowo, Banyubiru, Semarang, Jawa Tengah 50664</li>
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

<!-- Script -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
</body>
</html>
