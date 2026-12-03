<?php
require_once ('koneksi.php');
require_once ('auth.php');

$id = $_GET['id'];
echo $id;

$query = "SELECT * FROM anggota WHERE id = ?";

$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota</title>
</head>
<body>
    <h2>Edit Data Anggota<h2>

    <form action="proses_update.php" method="POST">

    <input type="hidden" name="id" value="<?= $row['id']; ?>">

    <label>Nomor Anggota</label><br>
    <input type="text" name="no_anggota" value="<?= htmlspecialchars($row['no_anggota']); ?>" max_length="15" required>
    <br><br>

    <label>Nama Anggota</label><br>
    <input type="text" name="nama_lengkap" value="<?= htmlspecialchars($row['nama_lengkap']); ?>" max_length="100" required>
    <br><br>

    <label>Email</label><br>
    <input type="text" name="email" value="<?= htmlspecialchars($row['email']); ?>" max_length="100" required>
    <br><br>

    <label>No HP</label><br>
    <input type="text" name="no_hp" value="<?= htmlspecialchars($row['no_hp']); ?>" max_length="50" required>
    <br><br>

    <label>Jenis Anggota</label><br>
    <select name="jenis_anggota" required>
        <option value="Mahasiswa"<?= $row['jenis_anggota'] == "Mahasiswa" ? "selected" : ""; ?>>Mahasiswa</option>
        <option value="Dosen"<?= $row['jenis_anggota'] == "Dosen" ? "selected" : ""; ?>>Dosen</option>
        <option value="Tenaga Kependidikan"<?= $row['jenis_anggota'] == "Tenaga Kependidikn" ? "selected" : ""; ?>>Tenaga Kependidikan</option>
    </select><br><br>

    <label>Alamat</label><br>
    <textarea name="alamat" rows="4" cols="40" required><?= htmlspecialchars($row['alamat']); ?></textarea>
    <br><br>

    <button type="submit" name="update">Kembali</button>
    <a href="data_anggota.php"></a>
</body>
</html>