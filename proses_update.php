<?php
require_once ('koneksi.php');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: form_anggota.php");
    exit;
}

$id = trim($_POST["id"] ?? "");
$no_anggota = trim($_POST["no_anggota"] ?? "");
$nama_lengkap = trim($_POST["nama_lengkap"] ?? "");
$email = trim($_POST["email"] ?? "");
$no_hp = trim($_POST["no_hp"] ?? "");
$jenis_anggota = trim($_POST["jenis_anggota"] ?? "");
$alamat = trim($_POST["alamat"] ?? "");

$query = "UPDATE anggota SET no_anggota = ?, nama_lengkap = ?, email = ?, no_hp = ?, jenis_anggota = ?, alamat = ? WHERE id = ?";

$stmt = mysqli_prepare($koneksi, $query);
mysqli_stmt_bind_param(
    $stmt, "ssssssi", $no_anggota, $nama_lengkap, $email, $no_hp, $jenis_anggota, $alamat, $id
);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header("Location: data_anggota.php?status=update");
    exit;
} else {
    die("Gagal mengubah data: " . mysqli_stmt_error($stmt));
}
?>