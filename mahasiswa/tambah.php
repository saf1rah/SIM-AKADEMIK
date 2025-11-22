<?php
include "../database.php";

if (isset($_POST['submit'])) {
    $nim = $_POST['nim'];
    $nama = $_POST['nama'];
    $jk = $_POST['jenis_kelamin'];
    $tgl = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    $prodi = $_POST['id_prodi'];
    $tahun = $_POST['tahun_masuk'];
    $status = $_POST['status'];

    $sql = "INSERT INTO mahasiswa VALUES (
            '$nim', '$nama', '$jk', '$tgl', '$alamat', 
            '$prodi', '$tahun', '$status'
    )";

    $conn->query($sql);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Tambah Mahasiswa</h2>

<form method="POST">

NIM:
<input type="text" name="nim" class="form-control" required>

Nama:
<input type="text" name="nama" class="form-control" required>

Jenis Kelamin:
<select name="jenis_kelamin" class="form-control">
    <option value="L">Laki-laki</option>
    <option value="P">Perempuan</option>
</select>

Tanggal Lahir:
<input type="date" name="tanggal_lahir" class="form-control">

Alamat:
<textarea name="alamat" class="form-control"></textarea>

Program Studi:
<select name="id_prodi" class="form-control">
    <?php
    $prodi = $conn->query("SELECT * FROM prodi");
    while ($p = $prodi->fetch_assoc()) {
        echo "<option value='{$p['id_prodi']}'>{$p['nama_prodi']}</option>";
    }
    ?>
</select>

Tahun Masuk:
<input type="number" name="tahun_masuk" class="form-control" required>

Status:
<select name="status" class="form-control">
    <option value="Aktif">Aktif</option>
    <option value="Cuti">Cuti</option>
    <option value="Lulus">Lulus</option>
    <option value="DO">Drop Out</option>
</select>

<br>
<button type="submit" name="submit" class="btn btn-success">Simpan</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

</body>
</html>
