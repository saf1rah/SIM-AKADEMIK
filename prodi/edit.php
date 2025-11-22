<?php
include "../database.php";

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM prodi WHERE id_prodi='$id'")->fetch_assoc();

if (isset($_POST['submit'])) {
    $kode = $_POST['kode_prodi'];
    $nama = $_POST['nama_prodi'];

    $sql = "UPDATE prodi SET
            kode_prodi='$kode',
            nama_prodi='$nama'
            WHERE id_prodi='$id'";

    $conn->query($sql);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Prodi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Edit Program Studi</h2>

<form method="POST">

Kode Prodi:
<input type="text" name="kode_prodi" class="form-control" value="<?= $data['kode_prodi'] ?>">

Nama Prodi:
<input type="text" name="nama_prodi" class="form-control" value="<?= $data['nama_prodi'] ?>">

<br>
<button type="submit" name="submit" class="btn btn-warning">Update</button>
<a href="index.php" class="btn btn-secondary">Kembali</a>

</form>

</body>
</html>
