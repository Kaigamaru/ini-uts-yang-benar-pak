<?php
include '../php/cek_session.php';
include '../php/koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM admin_profil LIMIT 1");
$admin = mysqli_fetch_assoc($query);
$nama_admin = $admin['nama'] ?? 'Admin Gili Pesona';
$foto_admin = !empty($admin['foto']) ? '../images/' . $admin['foto'] : '../images/default_admin.jpg';
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard Admin - Desa Wisata Gili Pesona</title>
  <link rel="stylesheet" href="../CSS/admin.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  <style>
    .modal-image {
      display: none;
      position: fixed;
      z-index: 999;
      padding-top: 60px;
      left: 0;
      top: 0;
      width: 100%;
      height: 100%;
      overflow: auto;
      background-color: rgba(0,0,0,0.8);
    }

    .modal-image-content {
      margin: auto;
      display: block;
      max-width: 80%;
      max-height: 80%;
      animation: zoomIn 0.3s;
      border-radius: 10px;
    }

    @keyframes zoomIn {
      from { transform: scale(0.7); opacity: 0; }
      to { transform: scale(1); opacity: 1; }
    }

    .close-modal {
      position: absolute;
      top: 30px;
      right: 50px;
      color: #fff;
      font-size: 40px;
      font-weight: bold;
      cursor: pointer;
      z-index: 1000;
    }

    .close-modal:hover {
      color: #ccc;
    }
  </style>
</head>
<body>
  <div class="admin-container">
    <!-- Sidebar -->
    <div class="sidebar admin-sidebar">
      <div class="admin-profile">
        <img src="<?= $foto_admin ?>" alt="Foto Admin" style="width: 100px; height: 100px; border-radius: 50%; cursor: pointer;" id="fotoAdmin">
      </div>
      <div class="admin-info">
        <h3><?= htmlspecialchars($nama_admin) ?></h3>

        <a href="edit_profil.php" class="logout-btn" style="margin-bottom: 12px;">
          <i class="fas fa-user-cog"></i> Edit Profil Admin
        </a>

        <a href="logout_admin.html" class="logout-btn">
          <i class="fas fa-sign-out-alt"></i> Keluar
        </a>
      </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
      <div class="topbar">
        <div class="toggle-sidebar">
          <i class="fas fa-bars"></i>
        </div>
        <div class="page-title">
          <h2>Dashboard</h2>
        </div>
      </div>

      <div class="content-area">
        <div class="card-body">
          <div class="quick-actions-grid">
            <a href="kelola_destinasi.php" class="action-item">
              <i class="fas fa-map-marked-alt"></i>
              <span>Edit Destinasi</span>
            </a>
            <a href="kelola_paket.php" class="action-item">
              <i class="fas fa-suitcase-rolling"></i>
              <span>Kelola Paket Wisata</span>
            </a>
            <a href="kelola_produk.php" class="action-item">
              <i class="fas fa-shopping-bag"></i>
              <span>Edit Produk</span>
            </a>
            <a href="edit_about.php" class="action-item">
              <i class="fas fa-info-circle"></i>
              <span>Edit About Us</span>
            </a>
            <a href="edit_kontak.php" class="action-item">
              <i class="fas fa-address-book"></i>
              <span>Edit Kontak</span>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Gambar -->
  <div id="modalGambar" class="modal-image">
    <span class="close-modal" id="tutupModal">&times;</span>
    <img class="modal-image-content" id="gambarZoom">
  </div>

  <script src="../js/admin.js"></script>
  <script>
    // Toggle sidebar
    document.querySelector('.toggle-sidebar').addEventListener('click', function() {
      document.querySelector('.sidebar').classList.toggle('active');
    });

    // Zoom gambar
    const modal = document.getElementById("modalGambar");
    const img = document.getElementById("fotoAdmin");
    const modalImg = document.getElementById("gambarZoom");
    const span = document.getElementById("tutupModal");

    img.onclick = function() {
      modal.style.display = "block";
      modalImg.src = this.src;
    }

    span.onclick = function() {
      modal.style.display = "none";
    }

    window.onclick = function(event) {
      if (event.target == modal) {
        modal.style.display = "none";
      }
    }
  </script>
</body>
</html>
