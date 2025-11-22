<?php
include "../database.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Data Mahasiswa</h2>
<a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Mahasiswa</a>

<table class="table table-bordered table-striped">
    <tr>
        <th>NIM</th>
        <th>Nama</th>
        <th>Jenis Kelamin</th>
        <th>Tanggal Lahir</th>
        <th>Alamat</th>
        <th>Program Studi</th>
        <th>Tahun Masuk</th>
        <th>Status</th>
        <th>Aksi</th>
    </tr>

<?php
$sql = "SELECT m.*, p.nama_prodi 
        FROM mahasiswa m 
        JOIN prodi p ON m.id_prodi = p.id_prodi";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['nim']}</td>
            <td>{$row['nama']}</td>
            <td>{$row['jenis_kelamin']}</td>
            <td>{$row['tanggal_lahir']}</td>
            <td>{$row['alamat']}</td>
            <td>{$row['nama_prodi']}</td>
            <td>{$row['tahun_masuk']}</td>
            <td>{$row['status']}</td>
            <td>
                <a href='edit.php?nim={$row['nim']}' class='btn btn-warning btn-sm'>Edit</a>
                <a href='hapus.php?nim={$row['nim']}' class='btn btn-danger btn-sm'
                onclick=\"return confirm('Yakin ingin menghapus data ini?');\">
                Hapus</a>
            </td>
         </tr>";
}
?>
</table>

</body>
</html>
