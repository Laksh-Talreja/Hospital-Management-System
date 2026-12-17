<?php
include 'db.php';

$id = $_GET['id'];
$conn->query("CALL delete_department($id)");

header("Location: view_departments.php");
?>