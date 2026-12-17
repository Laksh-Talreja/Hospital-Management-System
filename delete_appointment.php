<?php
include 'db.php';

$id = $_GET['id'];
$conn->query("CALL delete_appointment($id)");

header("Location: view_appointments.php");
?>