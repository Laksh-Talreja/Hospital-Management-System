<?php
include 'db.php';

if ($_POST) {
    $name = $_POST['name'];
    $location = $_POST['location'];

    $stmt = $conn->prepare("CALL add_department(?, ?)");
    $stmt->bind_param("ss", $name, $location);
    $stmt->execute();

    $stmt->close();
    $conn->next_result();
    header("Location: view_departments.php");
}
?>

<?php include 'department_form.php'; ?>