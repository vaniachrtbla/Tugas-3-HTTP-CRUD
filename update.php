<?php
include 'koneksi.php';

if (!isset($_GET['id'])) {
    die("ID tidak ditemukan.");
}

$id = (int) $_GET['id'];

$query = "SELECT * FROM pendaftar WHERE id=$id";
$result = mysqli_query($koneksi, $query);

if (mysqli_num_rows($result) == 0) {
    die("Data tidak ditemukan.");
}

$data = mysqli_fetch_assoc($result);
$minat = explode(', ', $data['minat_topik']);

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $no_hp = $_POST['no_hp'];
    $password = $_POST['password'];
    $jurusan = $_POST['jurusan'];
    $minat_topik = isset($_POST['minat_topik']) ? implode(', ', $_POST['minat_topik']) : '';
    $gender = $_POST['gender'];
    $alasan = $_POST['alasan'];

    $sql = "UPDATE pendaftar 
            SET nama='$nama', email='$email', no_hp='$no_hp', password='$password',
                jurusan='$jurusan', minat_topik='$minat_topik', gender='$gender', alasan='$alasan' 
            WHERE id=$id";
    $update = mysqli_query($koneksi, $sql);

    if ($update) {
        header("Location: index.php");
        exit;
    } else {
        echo "Gagal memperbarui data: " . mysqli_error($koneksi);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Update</title>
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
        <form method="POST" action="update.php?id=<?= $id ?>" class="p-5 bg-light w-50 rounded">
            <input type="hidden" name="id" value="<?= $id ?>">
            <h2 class="text-center mb-4">Update Data</h2>
            <hr>
            <!--Nama & Email-->
            <div class="d-flex gap-4 mb-3">
                <div class="form-group w-50 mt-2">
                    <label for="inputNama" class="form-label mb-2">Nama Lengkap</label>
                    <input type="text" class="form-control" name="nama" placeholder="Masukkan nama Anda" 
                        value="<?= $data['nama'] ?>" required>
                </div>
                <div class="form-group w-50 mt-2">
                    <label for="inputEmail" class="form-label mb-2">Alamat Email</label>
                    <input type="email" class="form-control" name="email" placeholder="contoh@email.com" 
                        value="<?= $data['email'] ?>" required>
                </div>
            </div>
            <div class="d-flex gap-4">
            <!--Nomor Telepon & Password-->
                <div class="form-group w-50 mb-3">
                    <label for="inputTelp" class="form-label mb-2">Nomor Telepon</label>
                    <input type="tel" class="form-control" name="no_hp" placeholder="08xxxxxxxxxx" 
                        value="<?= $data['no_hp'] ?>" required>
                </div>
                <div class="form-group w-50 mb-3">
                    <label for="inputPassword" class="form-label mb-2">Password Akun</label>
                    <input type="password" class="form-control" name="password" id="inputPassword" 
                        value="<?= $data['password'] ?>" required>
                </div>
            </div>
            <!--Jurusan-->
            <div class="mb-3">
                <label class="form-label mb-2">Jurusan</label>
                <select class="form-select" name="jurusan" value="<?= $data['jurusan'] ?>" required>
                    <option selected>Pilih Jurusan ... </option>
                    <option value="TI" <?= $data['jurusan'] == 'TI' ? 'selected' : '' ?>>Teknik Industri</option>
                    <option value="IF" <?= $data['jurusan'] == 'IF' ? 'selected' : '' ?>>Informatika</option>
                    <option value="TK" <?= $data['jurusan'] == 'TK' ? 'selected' : '' ?>>Teknik Kimia</option>
                    <option value="SI" <?= $data['jurusan'] == 'SI' ? 'selected' : '' ?>>Sistem Informasi</option>
                </select>
            </div>
            <!--Minat Topik-->
            <div class="mb-3">
                <label for="pilihMinat" class="form-label mb-2">Minat Topik (Bisa pilih lebih dari satu)</label>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="minat_topik[]" value="Event Kampus" 
                        <?= in_array("Event Kampus", $minat) ? 'checked' : '' ?> id="checkDefault1">
                    <label class="form-check-label" for="checkDefault1">Event Kampus</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="minat_topik[]" value="Teknologi" 
                        <?= in_array("Teknologi", $minat) ? 'checked' : '' ?> id="checkDefault2">
                    <label class="form-check-label" for="checkDefault2">Teknologi</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="minat_topik[]" value="Politik" 
                        <?= in_array("Politik", $minat) ? 'checked' : '' ?> id="checkDefault3">
                    <label class="form-check-label" for="checkDefault3">Politik</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="minat_topik[]" value="Musik" 
                        <?= in_array("Musik", $minat) ? 'checked' : '' ?> id="checkDefault4">
                    <label class="form-check-label" for="checkDefault4">Musik</label>
                </div>
            </div>
            <!--Gender-->
            <div class="mb-3">
                <label class="form-label mb-2">Gender</label>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender" 
                        value="Laki-laki" <?= $data['gender'] == 'Laki-laki' ? 'checked' : '' ?> required>
                    <label class="form-check-label">Laki-laki</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender" 
                        value="Perempuan" <?= $data['gender'] == 'Perempuan' ? 'checked' : '' ?> required>
                    <label class="form-check-label">Perempuan</label>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="gender" 
                        value="Lainnya" <?= $data['gender'] == 'Lainnya' ? 'checked' : '' ?> required>
                    <label class="form-check-label">Lainnya</label>
                </div>
            </div>
            <!--Alasan Bergabung-->
            <div class="form-group">
                <label class="form-label mb-2">Alasan Bergabung</label>    
                <textarea class="form-control" name="alasan" rows="3"><?= $data['alasan'] ?></textarea>
            </div>
            <!--Buttons-->
            <div class="d-flex justify-content-between mt-4">
                <button type="submit" name="update" class="btn btn-primary w-100 me-2" id="submit">Update Data</button>
                <input class="btn btn-danger" style="width: 100px;" type="reset" value="Reset">
            </div>
        </form>
    </div>
</body>
</html>