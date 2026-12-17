<?php
include 'db.php';

$id = $_GET['id'];
$conn->query("CALL delete_patient($id)");

header("Location: view_patients.php");
?>