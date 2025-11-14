<?php
include '../php/cek_session.php';
include '../php/koneksi.php';

// Ambil semua data from about_section
$sections = mysqli_query($conn, "SELECT * FROM about_section");
$section_data = [];
while ($row = mysqli_fetch_assoc($sections)) {
    $section_data[$row['tipe']] = $row;
}

// Proses simpan
if (isset($_POST['simpan'])) {
    // Upload foto umum (jika ada)
    $foto_umum = '';
    if (!empty($_FILES['foto_umum']['name'])) {
        $ext = pathinfo($_FILES['foto_umum']['name'], PATHINFO_EXTENSION);
        $foto_umum = 'umum_' . time() . '.' . $ext;
        $upload_path = '../uploads/' . $foto_umum;
        move_uploaded_file($_FILES['foto_umum']['tmp_name'], $upload_path);
    }

    foreach (['sejarah', 'visi', 'misi'] as $tipe) {
        $konten = isset($_POST[$tipe]) ? mysqli_real_escape_string($conn, $_POST[$tipe]) : '';
        $foto_lama = $section_data[$tipe]['foto'] ?? '';
        $foto_baru = $foto_umum ?: $foto_lama;

        // Jika tidak ada konten dan belum ada data sebelumnya, lewati
        if (trim($konten) === '' && !isset($section_data[$tipe])) {
            continue;
        }

        if (isset($section_data[$tipe])) {
            $query = "UPDATE about_section SET ";
            if (trim($konten) !== '') {
                $query .= "konten='$konten', ";
            }
            $query .= "foto='$foto_baru' WHERE tipe='$tipe'";
            mysqli_query($conn, $query);
        } else {
            if (trim($konten) !== '') {
                mysqli_query($conn, "INSERT INTO about_section (tipe, konten, foto) VALUES ('$tipe', '$konten', '$foto_baru')");
            }
        }
    }

    header("Location: edit_about.php?success=1");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Tentang Kami</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f7fa;
            font-family: 'Segoe UI', sans-serif;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        .form-control, .btn {
            border-radius: 10px;
        }
        .btn-primary {
            background-color: #007c6c;
            border: none;
        }
        .btn-secondary {
            background-color: #6c757d;
            border: none;
        }
        .btn-close {
            background-color: #ddd;
        }
        h2 {
            color: #007c6c;
        }
        img.preview-img {
            border-radius: 10px;
            margin-top: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
<div class="container position-relative">
    <!-- Tombol keluar -->
    <a href="dashboard.php" class="btn-close position-absolute top-0 end-0 m-3" title="Tutup halaman"></a>

    <h2>Edit Tentang Kami</h2>
    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Perubahan berhasil disimpan!</div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <?php foreach (['sejarah' => 'Sejarah', 'visi' => 'Visi', 'misi' => 'Misi'] as $tipe => $label): ?>
            <div class="mb-4">
                <label class="form-label"><?= $label ?> (opsional)</label>
                <textarea name="<?= $tipe ?>" class="form-control" rows="4"><?= htmlspecialchars($section_data[$tipe]['konten'] ?? '') ?></textarea>
            </div>
        <?php endforeach; ?>

        <div class="mb-4">
            <label class="form-label">Ganti Foto Umum (opsional)</label>
            <input type="file" name="foto_umum" class="form-control">
            <?php 
                foreach (['sejarah', 'visi', 'misi'] as $tipe) {
                    if (!empty($section_data[$tipe]['foto'])) {
                        echo '<img src="../uploads/' . $section_data[$tipe]['foto'] . '" width="200" class="preview-img">';
                        break;
                    }
                }
            ?>
        </div>

        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        <a href="dashboard.php" class="btn btn-secondary ms-2">Batal</a>
    </form>
</div>
</body>
</html>
