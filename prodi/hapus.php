<?php
include "../database.php";

$id = $_GET['id'];

$conn->query("DELETE FROM prodi WHERE id_prodi='$id'");
header("Location: index.php");
?>
