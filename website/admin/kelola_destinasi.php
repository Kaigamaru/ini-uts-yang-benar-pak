<?php
include '../php/cek_session.php';
include '../php/koneksi.php';

if (!$conn) {
    die("Gagal terkoneksi ke database.");
}

// Proses hapus
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM destinasi WHERE id=$id");
    header("Location: kelola_destinasi.php");
    exit();
}

// Ambil data untuk proses edit
$editData = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM destinasi WHERE id=$editId");
    if (mysqli_num_rows($result) > 0) {
        $editData = mysqli_fetch_assoc($result);
    }
}

// Proses tambah/edit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id        = $_POST['id'] ?? '';
    $nama      = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);

    if (strlen($kategori) < 5) {
        die("Kategori tidak valid.");
    }

    // Upload gambar
    $gambar = '';
    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/images/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $ext       = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
        $filename  = uniqid() . '.' . strtolower($ext);
        $targetImg = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetImg)) {
            $gambar = 'uploads/images/' . $filename; // path relatif
        }
    }

    // Upload video
    $video = '';
    if (isset($_FILES['video']) && $_FILES['video']['error'] === UPLOAD_ERR_OK) {
        $allowed   = ['mp4','webm','ogg'];
        $ext       = strtolower(pathinfo($_FILES['video']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, $allowed)) {
            $uploadVid = '../uploads/videos/';
            if (!is_dir($uploadVid)) mkdir($uploadVid, 0755, true);

            $vidName   = uniqid() . '.' . $ext;
            $targetVid = $uploadVid . $vidName;

            if (move_uploaded_file($_FILES['video']['tmp_name'], $targetVid)) {
                $video = 'uploads/videos/' . $vidName; // path relatif
            }
        }
    }

    // Update
    if ($id) {
        $query  = "UPDATE destinasi 
                   SET nama='$nama', deskripsi='$deskripsi', kategori='$kategori'";
        if ($gambar) $query .= ", gambar='$gambar'";
        if ($video)  $query .= ", video='$video'";
        $query .= " WHERE id=" . intval($id);
    } else {
        $query = "INSERT INTO destinasi (nama, deskripsi, gambar, video, kategori)
                  VALUES ('$nama', '$deskripsi', '$gambar', '$video', '$kategori')";
    }

    mysqli_query($conn, $query);
    header("Location: kelola_destinasi.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Destinasi</title>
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
        table img {
            border-radius: 8px;
        }
        h2 {
            color: #007c6c;
        }
    </style>    <style>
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
        table img {
            border-radius: 8px;
        }
        h2 {
            color: #007c6c;
        }
    </style>
</head>
<body>
<div class="container position-relative">
    <a href="dashboard.php" class="btn-close position-absolute top-0 end-0 m-3" aria-label="Close"></a>

    <h2><?= $editData ? 'Edit Destinasi' : 'Tambah Destinasi' ?></h2>
    <form method="POST" enctype="multipart/form-data" class="mb-4">
        <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
        <div class="mb-3">
            <input type="text" name="nama" class="form-control" placeholder="Nama destinasi" required
                   value="<?= $editData['nama'] ?? '' ?>">
        </div>
        <div class="mb-3">
            <textarea name="deskripsi" class="form-control" placeholder="Deskripsi" required><?= $editData['deskripsi'] ?? '' ?></textarea>
        </div>
        <div class="mb-3">
            <select name="kategori" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                <?php
                  $opsi=['Wisata Pendidikan','Wisata Alam','Wisata Budaya'];
                  foreach($opsi as $o){
                    $sel = (isset($editData['kategori']) && $editData['kategori']==$o) ? 'selected':'';
                    echo "<option value='$o' $sel>$o</option>";
                  }
                ?>
            </select>
        </div>

        <!-- Upload gambar -->
        <div class="mb-3">
            <label class="form-label">Upload Gambar (opsional)</label>
            <input type="file" name="gambar" class="form-control" accept="image/*">
            <?php if (!empty($editData['gambar'])): ?>
                <small>Gambar saat ini: <img src="../<?= $editData['gambar'] ?>" width="100"></small>
            <?php endif; ?>
        </div>

        <!-- Upload video -->
        <div class="mb-3">
            <label class="form-label">Upload Video (opsional)</label>
            <input type="file" name="video" class="form-control" accept="video/*">
            <?php if (!empty($editData['video'])): ?>
                <small>Video saat ini: 
                  <a href="../<?= $editData['video'] ?>" target="_blank">Lihat Video</a>
                </small>
            <?php endif; ?>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <?php if ($editData): ?>
            <a href="kelola_destinasi.php" class="btn btn-secondary ms-2">Batal</a>
        <?php endif; ?>
    </form>

    <!-- TABEL DATA -->
    <table class="table table-bordered table-striped">
        <thead class="table-success">
        <tr>
            <th>Nama</th>
            <th>Deskripsi</th>
            <th>Kategori</th>
            <th>Gambar</th>
            <th>Video</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $data = mysqli_query($conn, "SELECT * FROM destinasi ORDER BY id DESC");
        while ($d = mysqli_fetch_assoc($data)): ?>
            <tr>
                <td><?= htmlspecialchars($d['nama']) ?></td>
                <td><?= htmlspecialchars($d['deskripsi']) ?></td>
                <td><?= htmlspecialchars($d['kategori']) ?></td>
                <td>
                    <?php if ($d['gambar']): ?>
                        <img src="../<?= htmlspecialchars($d['gambar']) ?>" width="110">
                    <?php else: echo '-'; endif; ?>
                </td>
                <td>
                    <?php if ($d['video']): ?>
                        <video width="110" height="70" muted style="object-fit:cover;">
                            <source src="../<?= htmlspecialchars($d['video']) ?>">
                        </video>
                    <?php else: echo '-'; endif; ?>
                </td>
                <td>
                    <a href="kelola_destinasi.php?edit=<?= $d['id'] ?>" class="btn btn-warning btn-sm me-1">Edit</a>
                    <a href="kelola_destinasi.php?hapus=<?= $d['id'] ?>" class="btn btn-danger btn-sm"
                       onclick="return confirm('Yakin ingin menghapus?')">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>