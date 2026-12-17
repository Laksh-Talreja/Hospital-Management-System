<?php
include 'db.php';

$id = $_GET['id'];
$conn->query("CALL delete_billing($id)");

header("Location: view_billing.php");
?>