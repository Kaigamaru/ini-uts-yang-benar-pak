<?php
include '../php/cek_session.php';
include '../php/koneksi.php';

if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM produk WHERE id=$id");
    header("Location: kelola_produk.php");
    exit();
}

$editData = null;
if (isset($_GET['edit'])) {
    $editId = intval($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM produk WHERE id=$editId");
    if (mysqli_num_rows($result) > 0) {
        $editData = mysqli_fetch_assoc($result);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga = floatval($_POST['harga']);
    $gambar = '';

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/';
        $filename = basename($_FILES['gambar']['name']);
        $targetFile = $uploadDir . $filename;

        if (move_uploaded_file($_FILES['gambar']['tmp_name'], $targetFile)) {
            $gambar = 'uploads/' . $filename;
        }
    } elseif ($id) {
        $result = mysqli_query($conn, "SELECT gambar FROM produk WHERE id=" . intval($id));
        if ($row = mysqli_fetch_assoc($result)) {
            $gambar = $row['gambar'];
        }
    }

    if ($id) {
        $query = "UPDATE produk SET nama='$nama', deskripsi='$deskripsi', harga=$harga, gambar='$gambar' WHERE id=" . intval($id);
    } else {
        $query = "INSERT INTO produk (nama, deskripsi, harga, gambar) VALUES ('$nama', '$deskripsi', $harga, '$gambar')";
    }

    mysqli_query($conn, $query);
    header("Location: kelola_produk.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Produk</title>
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
    </style>
</head>
<body>
<div class="container position-relative">
    <a href="dashboard.php" class="btn-close position-absolute top-0 end-0 m-3" aria-label="Close"></a>

    <h2><?= $editData ? 'Edit Produk' : 'Tambah Produk' ?></h2>
    <form method="POST" enctype="multipart/form-data" class="mb-4">
        <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
        <div class="mb-3">
            <input type="text" name="nama" class="form-control" placeholder="Nama produk" required value="<?= $editData['nama'] ?? '' ?>">
        </div>
        <div class="mb-3">
            <textarea name="deskripsi" class="form-control" placeholder="Deskripsi produk" required><?= $editData['deskripsi'] ?? '' ?></textarea>
        </div>
        <div class="mb-3">
            <input type="number" step="0.01" name="harga" class="form-control" placeholder="Harga (Rp)" required value="<?= $editData['harga'] ?? '' ?>">
        </div>
        <div class="mb-3">
            <input type="file" name="gambar" class="form-control" accept="image/*">
            <?php if (!empty($editData['gambar'])): ?>
                <div class="mt-2">
                    <small class="d-block mb-1">Gambar saat ini:</small>
                    <img src="../<?= $editData['gambar'] ?>" width="120">
                </div>
            <?php endif; ?>
        </div>
        <button type="submit" class="btn btn-primary">Simpan</button>
        <?php if ($editData): ?>
            <a href="kelola_produk.php" class="btn btn-secondary ms-2">Batal</a>
        <?php endif; ?>
    </form>

    <div class="table-wrapper">
        <table class="table table-bordered table-striped">
            <thead class="table-success">
            <tr>
                <th>Nama</th>
                <th>Deskripsi</th>
                <th>Harga</th>
                <th>Gambar</th>
                <th>Aksi</th>
            </tr>
            </thead>
            <tbody>
            <?php
            $data = mysqli_query($conn, "SELECT * FROM produk");
            while ($d = mysqli_fetch_assoc($data)) {
                echo "<tr>
                    <td>" . htmlspecialchars($d['nama']) . "</td>
                    <td>" . htmlspecialchars($d['deskripsi']) . "</td>
                    <td>Rp " . number_format($d['harga'], 2, ',', '.') . "</td>
                    <td><img src='../" . htmlspecialchars($d['gambar']) . "' width='100'></td>
                    <td>
                        <a href='kelola_produk.php?edit={$d['id']}' class='btn btn-warning btn-sm me-1'>Edit</a>
                        <a href='kelola_produk.php?hapus={$d['id']}' class='btn btn-danger btn-sm' onclick=\"return confirm('Yakin ingin menghapus produk ini?')\">Hapus</a>
                    </td>
                </tr>";
            }
            ?>
            </tbody>
        </table>
    </div>
</div>
</body>
</html>
