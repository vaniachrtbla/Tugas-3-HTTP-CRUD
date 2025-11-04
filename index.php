<?php 
include 'koneksi.php'; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Kabar Kampus</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body>
<!--Navbar-->
<nav class="navbar bg-body-secondary">
  <div class="container-fluid d-flex justify-content-between align-items-center">
    <a href="index.php" class="navbar-brand ms-5 h1">Kabar Kampus</a>
    <a href="form.php" class="btn btn-success me-5">Form Registrasi</a>
  </div>
</nav>
<!--Konten Dashboard-->
<div class="container mt-4 ms-5">
  <h2>Dashboard Pendaftaran</h2>
  <table class="table mt-3 align-middle">
    <thead>
      <tr>
        <th>ID</th>
        <th>Nama</th>
        <th>Jurusan</th>
        <th>Gender</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php
      $query = "SELECT * FROM pendaftar ORDER BY id ASC";
      $result = mysqli_query($koneksi, $query);

      if (mysqli_num_rows($result) == 0){
        echo "<tr>
                <td colspan='5' class='text-center'>Tidak ada data</td>
              </tr>";
      } else{
        while ($row = mysqli_fetch_assoc($result)){
          echo "<tr>
                  <td>{$row['id']}</td>
                  <td>{$row['nama']}</td>
                  <td>{$row['jurusan']}</td>
                  <td>{$row['gender']}</td>
                  <td>
                    <a href='detail.php?id={$row['id']}' class='btn btn-primary btn-sm me-1'><i class='bi bi-eye'></i></a>
                    <a href='update.php?id={$row['id']}' class='btn btn-warning btn-sm me-1'><i class='bi bi-pencil'></i></a>
                    <a href='delete.php?id={$row['id']}' class='btn btn-danger btn-sm'><i class='bi bi-trash'></i></a>
                  </td>
                </tr>";
        }
      }
      ?>
    </tbody>
  </table>
</div>
</body>
</html>