<?php
include 'db.php';

if ($_POST) {
    $patient_id = $_POST['patient_id'];
    $appointment_id = $_POST['appointment_id'];
    $amount = $_POST['amount'];
    $status = $_POST['status'];
    $date = $_POST['date'];

    $stmt = $conn->prepare("CALL add_billing(?, ?, ?, ?, ?)");
    $stmt->bind_param("iidss", $patient_id, $appointment_id, $amount, $status, $date);
    $stmt->execute();
 
    $stmt->close();
    $conn->next_result();
    header("Location: view_billing.php");
}
?>

<?php include 'billing_form.php'; ?>