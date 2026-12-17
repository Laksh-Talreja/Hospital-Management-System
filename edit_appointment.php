<?php 
include 'db.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM appointments WHERE appointment_id=$id")->fetch_assoc();

if ($_POST) {
    $status = $_POST['status'];

    $conn->query("CALL edit_appointment(
        $id,
        {$data['patient_id']},
        {$data['doctor_id']},
        '{$data['appointment_date']}',
        '{$data['appointment_time']}',
        '$status'
    )");

    header("Location: view_appointments.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Appointment</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f3ecff;
            padding: 20px;
        }

        .container {
            max-width: 500px;
            margin: auto;
        }

        .back {
            color: #6f42c1;
            text-decoration: none;
        }

        h2 {
            text-align: center;
            color: #6f42c1;
        }

        .form-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-top: 10px;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            margin-top: 15px;
            padding: 10px;
            background: #6f42c1;
            color: white;
            border: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

<a href="view_appointments.php" class="back">← Back</a>

<h2>✏️ Edit Appointment</h2>

<div class="form-card">
<form method="POST">

<label>Status</label>
<input type="text" name="status" value="<?= $data['status'] ?>">

<button type="submit">Update</button>

</form>
</div>

</div>

</body>
</html>