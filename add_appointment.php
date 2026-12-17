<?php
include 'db.php';

if ($_POST) {
    $patient_id = $_POST['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    $date = $_POST['date'];
    $time = $_POST['time'];
    $status = $_POST['status'];

    $stmt = $conn->prepare("CALL add_appointment(?, ?, ?, ?, ?)");
    $stmt->bind_param("iisss", $patient_id, $doctor_id, $date, $time, $status);
    $stmt->execute();

    $stmt->close();
    $conn->next_result();
    header("Location: view_appointments.php");
}
?>

<?php include 'appointment_form.php'; ?>