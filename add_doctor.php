<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];
    $specialization = $_POST['specialization'];
    $phone = $_POST['phone'];
    $email = $_POST['email'];
    $department_id = $_POST['department_id'];
    $salary = $_POST['salary'];

    $stmt = $conn->prepare("CALL add_doctor(?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sissssii", $name, $age, $gender, $specialization, $phone, $email, $department_id, $salary);
    $stmt->execute();
    
    $stmt->close();
    $conn->next_result();

    header("Location: view_doctors.php");
}
?>

<?php include 'doctor_form.php'; ?>