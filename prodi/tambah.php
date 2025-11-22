<?php
include "../database.php";

if (isset($_POST['submit'])) {
    $kode = $_POST['kode_prodi'];
    $nama = $_POST['nama_prodi'];

    $sql = "INSERT INTO prodi (kode_prodi, nama_prodi)
            VALUES ('$kode', '$nama')";

    $conn->query($sql);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Prodi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Tambah Program Studi</h2>

<form method="POST">

Kode Prodi:
<input type="text" name="kode_prodi" class="form-control" required>

Nama Prodi:
<input type="text" name="nama_prodi" class="form-control" required>

<br>
<button type="submit" name="submit" class="btn btn-success">Simpan</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

</body>
</html>
