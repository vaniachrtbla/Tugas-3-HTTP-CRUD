<?php 
include 'koneksi.php';
if (!isset($_GET['id'])) die("ID tidak ditemukan.");

$id = (int) $_GET['id'];
$result = $koneksi->query("SELECT * FROM pendaftar WHERE id=$id");

if ($result->num_rows == 0){
    die("Data tidak ditemukan.");
}

$data = $result->fetch_assoc();
// Cek jika minat topik kosong
if (trim($data['minat_topik']) === "" || is_null($data['minat_topik'])){
    $data['minat_topik'] = "-";
} else{
    // Tambah titik di akhir minat topik
    $data['minat_topik'] = rtrim($data['minat_topik'], ', ') . '.';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Detail Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<nav class="navbar bg-body-secondary">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <a href="index.php" class="navbar-brand ms-5 h1">Kabar Kampus</a>
    <a href="form.php" class="btn btn-success me-5">Form Registrasi</a>
  </div>
</nav>

<div class="container my-4">
    <div class="card p-3 mb-2 bg-secondary-subtle text-secondary-emphasis shadow-sm">
        <h5 class="fw-bold mb-2">Data Pendaftar</h5>
        <div class="mb-2">ID: <?= $data['id'] ?></div>
        <div class="mb-2">Nama: <?= $data['nama'] ?></div>
        <div class="mb-2">Email: <?= $data['email'] ?></div>
        <div class="mb-2">Nomor Telepon: <?= $data['no_hp'] ?></div>
        <div class="mb-2">Password: <?= $data['password'] ?></div>
        <div class="mb-2">Jurusan: <?= $data['jurusan'] ?></div>
        <div class="mb-2">Minat Topik: <?= $data['minat_topik'] ?></div>
        <div class="mb-2">Gender: <?= $data['gender'] ?></div>
        <div class="mb-2">Alasan: <?= $data['alasan'] ?></div>
    </div>
    <a href="index.php" class="btn btn-dark mt-2">Kembali ke Dashboard</a>
</div>
</body>
</html>