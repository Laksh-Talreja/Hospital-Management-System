<?php
include 'db.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM patients WHERE patient_id=$id")->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $age = $_POST['age'];

    $conn->query("CALL edit_patient(
        $id,
        '$name',
        $age,
        '{$data['gender']}',
        '{$data['phone']}',
        '{$data['address']}',
        '{$data['disease']}',
        {$data['doctor_id']}
    )");

    header("Location: view_patients.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Patient</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #eafaf1;
            padding: 20px;
        }

        .container {
            max-width: 500px;
            margin: auto;
        }

        .back {
            color: #198754;
            text-decoration: none;
        }

        h2 {
            text-align: center;
            color: #198754;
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
            background: #198754;
            color: white;
            border: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

<a href="view_patients.php" class="back">← Back</a>

<h2>✏️ Edit Patient</h2>

<div class="form-card">
<form method="POST">

<label>Name</label>
<input type="text" name="name" value="<?= $data['name'] ?>">

<label>Age</label>
<input type="number" name="age" value="<?= $data['age'] ?>">

<button type="submit">Update</button>

</form>
</div>

</div>

</body>
</html>