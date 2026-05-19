<?php
$conn = new mysqli("localhost", "root", "", "perpustakaan");

$id = $_GET['id'];

$conn->query("DELETE FROM books WHERE id=$id");

header("Location: index.php");
?>