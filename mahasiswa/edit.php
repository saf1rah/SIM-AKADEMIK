<?php
include "../database.php";

$nim = $_GET['nim'];
$data = $conn->query("SELECT * FROM mahasiswa WHERE nim='$nim'")->fetch_assoc();

if (isset($_POST['submit'])) {
    $nama = $_POST['nama'];
    $jk = $_POST['jenis_kelamin'];
    $tgl = $_POST['tanggal_lahir'];
    $alamat = $_POST['alamat'];
    $prodi = $_POST['id_prodi'];
    $tahun = $_POST['tahun_masuk'];
    $status = $_POST['status'];

    $sql = "UPDATE mahasiswa SET
            nama='$nama',
            jenis_kelamin='$jk',
            tanggal_lahir='$tgl',
            alamat='$alamat',
            id_prodi='$prodi',
            tahun_masuk='$tahun',
            status='$status'
            WHERE nim='$nim'";

    $conn->query($sql);
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Edit Mahasiswa</h2>

<form method="POST">

Nama:
<input type="text" name="nama" class="form-control" value="<?= $data['nama'] ?>">

Jenis Kelamin:
<select name="jenis_kelamin" class="form-control">
    <option value="L" <?= $data['jenis_kelamin']=='L'?'selected':'' ?>>Laki-laki</option>
    <option value="P" <?= $data['jenis_kelamin']=='P'?'selected':'' ?>>Perempuan</option>
</select>

Tanggal Lahir:
<input type="date" name="tanggal_lahir" class="form-control" value="<?= $data['tanggal_lahir'] ?>">

Alamat:
<textarea name="alamat" class="form-control"><?= $data['alamat'] ?></textarea>

Program Studi:
<select name="id_prodi" class="form-control">
    <?php
    $prodi = $conn->query("SELECT * FROM prodi");
    while ($p = $prodi->fetch_assoc()) {
        $sel = ($p['id_prodi'] == $data['id_prodi']) ? "selected" : "";
        echo "<option value='{$p['id_prodi']}' $sel>{$p['nama_prodi']}</option>";
    }
    ?>
</select>

Tahun Masuk:
<input type="number" name="tahun_masuk" class="form-control" value="<?= $data['tahun_masuk'] ?>">

Status:
<select name="status" class="form-control">
    <option value="Aktif" <?= $data['status']=='Aktif'?'selected':'' ?>>Aktif</option>
    <option value="Cuti" <?= $data['status']=='Cuti'?'selected':'' ?>>Cuti</option>
    <option value="Lulus" <?= $data['status']=='Lulus'?'selected':'' ?>>Lulus
