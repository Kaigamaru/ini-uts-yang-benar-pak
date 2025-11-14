<?php
include '../php/cek_session.php';
include '../php/koneksi.php';

// Ambil data kontak (jika ada)
$query = mysqli_query($conn, "SELECT * FROM contact_us LIMIT 1");

if (mysqli_num_rows($query) > 0) {
    $data = mysqli_fetch_assoc($query);
} else {
    $data = [
        'id' => 0,
        'alamat' => '',
        'telepon' => '',
        'email' => '',
        'ig' => '',
        'tiktok' => '',
        'wa' => ''
    ];
}

// Proses simpan
if (isset($_POST['simpan'])) {
    $alamat = mysqli_real_escape_string($conn, $_POST['alamat']);
    $telepon = mysqli_real_escape_string($conn, $_POST['telepon']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $ig = mysqli_real_escape_string($conn, $_POST['ig']);
    $tiktok = mysqli_real_escape_string($conn, $_POST['tiktok']);
    $wa = mysqli_real_escape_string($conn, $_POST['wa']);

    if ($data['id'] == 0) {
        mysqli_query($conn, "INSERT INTO contact_us (alamat, telepon, email, ig, tiktok, wa) VALUES ('$alamat', '$telepon', '$email', '$ig', '$tiktok', '$wa')");
    } else {
        mysqli_query($conn, "UPDATE contact_us SET alamat='$alamat', telepon='$telepon', email='$email', ig='$ig', tiktok='$tiktok', wa='$wa' WHERE id=" . $data['id']);
    }

    header("Location: edit_kontak.php?success=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Kontak</title>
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
        .btn-danger {
            background-color: #d9534f;
            border: none;
        }
        .btn-secondary {
            background-color: #6c757d;
            border: none;
        }
        h2 {
            color: #007c6c;
        }
    </style>
</head>
<body>
<div class="container position-relative">
    <a href="dashboard.php" class="btn-close position-absolute top-0 end-0 m-3" aria-label="Close"></a>

    <h2 class="mb-4">Edit Kontak</h2>

    <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Kontak berhasil diperbarui!</div>
    <?php endif; ?>

    <form method="post">
        <div class="mb-3">
            <label class="form-label">Alamat (opsional)</label>
            <textarea name="alamat" class="form-control" rows="3"><?= htmlspecialchars($data['alamat']) ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Telepon (opsional)</label>
            <input type="text" name="telepon" class="form-control" value="<?= htmlspecialchars($data['telepon']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Email (opsional)</label>
            <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($data['email']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Instagram (opsional)</label>
            <input type="text" name="ig" class="form-control" value="<?= htmlspecialchars($data['ig']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">TikTok (opsional)</label>
            <input type="text" name="tiktok" class="form-control" value="<?= htmlspecialchars($data['tiktok']) ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">WhatsApp (opsional)</label>
            <input type="text" name="wa" class="form-control" value="<?= htmlspecialchars($data['wa']) ?>">
        </div>

        <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
        <a href="dashboard.php" class="btn btn-secondary ms-2">Batal</a>
    </form>
</div>
</body>
</html>
