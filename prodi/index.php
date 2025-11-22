<?php
include "../database.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Program Studi</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-4">

<h2>Data Program Studi</h2>
<a href="tambah.php" class="btn btn-primary mb-3">+ Tambah Prodi</a>

<table class="table table-bordered table-striped">
    <tr>
        <th>ID</th>
        <th>Kode Prodi</th>
        <th>Nama Prodi</th>
        <th>Aksi</th>
    </tr>

<?php
$sql = "SELECT * FROM prodi";
$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['id_prodi']}</td>
            <td>{$row['kode_prodi']}</td>
            <td>{$row['nama_prodi']}</td>
            <td>
                <a href='edit.php?id={$row['id_prodi']}' class='btn btn-warning btn-sm'>Edit</a>
                <a href='hapus.php?id={$row['id_prodi']}' class='btn btn-danger btn-sm'
                onclick=\"return confirm('Yakin ingin menghapus prodi ini?');\">Hapus</a>
            </td>
         </tr>";
}
?>
</table>

</body>
</html>
