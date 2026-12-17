<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $disease = $_POST['disease'];
    $doctor_id = $_POST['doctor_id'];

    $stmt = $conn->prepare("CALL add_patient(?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sissssi", $name, $age, $gender, $phone, $address, $disease, $doctor_id);
    $stmt->execute();

    $stmt->close();
    $conn->next_result();
    header("Location: view_patients.php");
}
?>

<?php include 'patient_form.php'; ?>