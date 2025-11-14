<?php
include '../php/koneksi.php';

// Aktifkan error reporting (debug saat pengembangan)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Ambil data profil admin
$query = mysqli_query($conn, "SELECT * FROM admin_profil LIMIT 1");

if (mysqli_num_rows($query) > 0) {
    $data = mysqli_fetch_assoc($query);
} else {
    $data = [
        'id' => 0,
        'nama' => '',
        'email' => '',
        'foto' => ''
    ];
}

// Proses simpan saat form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $foto = $data['foto']; // Gunakan foto lama sebagai default

    // Cek jika ada upload file baru
    if (!empty($_FILES['foto']['name'])) {
        $ext = pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION);
        $foto_name = 'admin_' . time() . '.' . $ext;
        $upload_path = '../images/' . $foto_name;

        if (move_uploaded_file($_FILES['foto']['tmp_name'], $upload_path)) {
            $foto = $foto_name;
        }
    }

    // Insert atau Update tergantung data
    if ($data['id'] == 0) {
        mysqli_query($conn, "INSERT INTO admin_profil (nama, email, foto) VALUES ('$nama', '$email', '$foto')");
    } else {
        mysqli_query($conn, "UPDATE admin_profil SET nama='$nama', email='$email', foto='$foto' WHERE id=" . $data['id']);
    }

    header("Location: edit_profil.php?success=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Profil Admin</title>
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
        h2 {
            color: #007c6c;
        }
        img.preview {
            border-radius: 10px;
            margin-bottom: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
<div class="container position-relative">
    <a href="dashboard.php" class="btn-close position-absolute top-0 end-0 m-3" aria-label="Close"></a>

    <h2 class="mb-4">Edit Profil Admin</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Profil berhasil diperbarui!</div>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($data['email']) ?>" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Foto (opsional)</label><br>
            <?php if (!empty($data['foto'])): ?>
                <img src="../images/<?= htmlspecialchars($data['foto']) ?>" width="100" class="preview"><br>
            <?php endif; ?>
            <input type="file" name="foto" class="form-control">
        </div>
        <button type="submit" name="simpan" class="btn btn-primary">Simpan Perubahan</button>
        <a href="dashboard.php" class="btn btn-secondary ms-2">Kembali ke Dashboard</a>
    </form>
</div>
</body>
</html>
