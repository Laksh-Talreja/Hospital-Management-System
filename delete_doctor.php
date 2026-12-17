<?php
include 'db.php';

$id = $_GET['id'];
$conn->query("CALL delete_doctor($id)");

header("Location: view_doctors.php");
?>