<?php
include '../php/cek_session.php';
include '../php/koneksi.php';

if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    mysqli_query($conn, "DELETE FROM paket_wisata WHERE id=$id");
    header("Location: kelola_paket.php");
    exit();
}

$editData = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $q = mysqli_query($conn, "SELECT * FROM paket_wisata WHERE id=$id");
    if (mysqli_num_rows($q) > 0) {
        $editData = mysqli_fetch_assoc($q);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id        = $_POST['id'] ?? '';
    $nama      = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);
    $harga     = mysqli_real_escape_string($conn, $_POST['harga']);

    if ($id) {
        $query = "UPDATE paket_wisata SET nama='$nama', deskripsi='$deskripsi', harga='$harga' WHERE id=$id";
    } else {
        $query = "INSERT INTO paket_wisata (nama, deskripsi, harga) VALUES ('$nama', '$deskripsi', '$harga')";
    }

    mysqli_query($conn, $query);
    header("Location: kelola_paket.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kelola Paket Wisata</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { padding: 30px; background: #f9f9f9; }
        .container { background: white; padding: 25px; border-radius: 10px; }
        h2 { color: #2a9d8f; }
    </style>
</head>
<body>
<div class="container">
    <h2><?= $editData ? 'Edit Paket Wisata' : 'Tambah Paket Wisata' ?></h2>
    <form method="POST" class="mb-4">
        <input type="hidden" name="id" value="<?= $editData['id'] ?? '' ?>">
        <div class="mb-3">
            <input type="text" name="nama" class="form-control" placeholder="Nama Paket" required value="<?= $editData['nama'] ?? '' ?>">
        </div>
        <div class="mb-3">
            <textarea name="deskripsi" class="form-control" placeholder="Deskripsi" required><?= $editData['deskripsi'] ?? '' ?></textarea>
        </div>
        <div class="mb-3">
            <input type="text" name="harga" class="form-control" placeholder="Harga (contoh: Rp 100.000 / orang)" required value="<?= $editData['harga'] ?? '' ?>">
        </div>
        <button type="submit" class="btn btn-success">Simpan</button>
        <?php if ($editData): ?>
            <a href="kelola_paket.php" class="btn btn-secondary ms-2">Batal</a>
        <?php endif; ?>
    </form>

    <!-- Tabel Paket -->
    <table class="table table-bordered table-striped">
        <thead class="table-success">
        <tr>
            <th>Nama Paket</th>
            <th>Deskripsi</th>
            <th>Harga</th>
            <th>Aksi</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $q = mysqli_query($conn, "SELECT * FROM paket_wisata ORDER BY id DESC");
        while ($d = mysqli_fetch_assoc($q)): ?>
            <tr>
                <td><?= htmlspecialchars($d['nama']) ?></td>
                <td><?= nl2br(htmlspecialchars($d['deskripsi'])) ?></td>
                <td><?= htmlspecialchars($d['harga']) ?></td>
                <td>
                    <a href="kelola_paket.php?edit=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="kelola_paket.php?hapus=<?= $d['id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus paket ini?')">Hapus</a>
                </td>
            </tr>
        <?php endwhile; ?>
        </tbody>
    </table>
</div>
</body>
</html>
