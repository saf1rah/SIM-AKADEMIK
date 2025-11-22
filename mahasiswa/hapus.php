<?php
include "../database.php";

$nim = $_GET['nim'];

$conn->query("DELETE FROM mahasiswa WHERE nim='$nim'");
header("Location: index.php");
?>
