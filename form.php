<?php 
include 'koneksi.php'; 

if (isset($_POST['simpan'])) {
  $nama = $_POST['nama'];
  $email = $_POST['email'];
  $no_hp = $_POST['no_hp'];
  $password = $_POST['password'];
  $jurusan = $_POST['jurusan'];
  $minat_topik = isset($_POST['minat_topik']) ? implode(", ", $_POST['minat_topik']) : "";
  $gender = $_POST['gender'];
  $alasan = $_POST['alasan'];

  $query = "INSERT INTO pendaftar (nama, email, no_hp, password, jurusan, minat_topik, gender, alasan)
            VALUES ('$nama', '$email', '$no_hp', '$password', '$jurusan', '$minat_topik', '$gender', '$alasan')";
  mysqli_query($koneksi, $query);
  header("Location: index.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Registrasi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <!--Navbar-->
    <nav class="navbar bg-body-secondary">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <a href="index.php" class="navbar-brand mb-1 ms-5 h1">Kabar Kampus</a>
            <a href="index.php" class="btn btn-danger me-5">Kembali</a>
        </div>
    </nav>
    <!--Form-->
    <div class="d-flex justify-content-center align-items-center my-5">
        <form method="POST" action="" class="p-5 bg-light w-50 rounded">
            <h2 class="text-center mb-4">Formulir Pendaftaran Akun</h2>
            <hr>
            <!--Nama & Email-->
            <div class="d-flex gap-4 mb-3">
                <div class="form-group w-50 mt-2">
                    <label for="inputNama" class="form-label mb-2">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" placeholder="Masukkan nama Anda" required>
                </div>
                <div class="form-group w-50 mt-2">
                    <label for="inputEmail" class="form-label mb-2">Alamat Email</label>
                    <input type="email" class="form-control" name="email" placeholder="contoh@email.com" required>
                </div>
            </div>
            <div class="d-flex gap-4">
            <!--Nomor Telepon & Password-->
                <div class="form-group w-50 mb-3">
                    <label for="inputTelp" class="form-label mb-2">Nomor Telepon</label>
                    <input type="tel" class="form-control" name="no_hp" placeholder="08xxxxxxxxxx" required>
                </div>
                <div class="form-group w-50 mb-3">
                    <label for="inputPassword" class="form-label mb-2">Password Akun</label>
                    <input type="password" class="form-control" name="password" id="inputPassword" required>
                </div>
            </div>
            <!--Jurusan-->
            <div class="mb-3">
                <label class="form-label mb-2">Jurusan</label>
                <select class="form-select" name="jurusan" required>
                    <option selected>Pilih Jurusan ... </option>
                    <option value="TI">Teknik Industri</option>
                    <option value="IF">Informatika</option>
                    <option value="TK">Teknik Kimia</option>
                    <option value="SI">Sistem Informasi</option>
                </select>
            </div>
            <!--Minat Topik-->
            <div class="mb-3">
                <label for="pilihMinat" class="form-label mb-2">Minat Topik (Bisa pilih lebih dari satu)</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="minat_topik[]" value="Event Kampus" id="checkDefault1">
                    <label class="form-check-label" for="checkDefault1">Event Kampus</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="minat_topik[]" value="Teknologi" id="checkDefault2">
                    <label class="form-check-label" for="checkDefault2">Teknologi</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="minat_topik[]" value="Politik" id="checkDefault3">
                    <label class="form-check-label" for="checkDefault3">Politik</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="minat_topik[]" value="Musik" id="checkDefault4">
                    <label class="form-check-label" for="checkDefault4">Musik</label>
                </div>
            </div>
            <!--Gender-->
            <div class="mb-3">
                <label class="form-label mb-2">Gender</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender" value="Laki-laki" required>
                    <label class="form-check-label">Laki-laki</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender" value="Perempuan" required>
                    <label class="form-check-label">Perempuan</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender" value="Lainnya" required>
                    <label class="form-check-label">Lainnya</label>
                </div>
            </div>
            <!--Alasan Bergabung-->
            <div class="form-group">
                <label class="form-label mb-2">Alasan Bergabung</label>    
                <textarea class="form-control" name="alasan" rows="3"></textarea>
            </div>
            <!--Buttons-->
            <div class="d-flex justify-content-between mt-4">
                <button type="submit" name="simpan" class="btn btn-primary w-100 me-2">Daftar Sekarang</button>
                <input class="btn btn-danger" style="width: 100px;" type="reset" value="Reset">
            </div>
        </form>
    </div>
</body>
</html>