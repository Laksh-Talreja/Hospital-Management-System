<?php
include 'db.php';

$id = $_GET['id'];
$result = $conn->query("SELECT * FROM doctors WHERE doctor_id=$id");
$data = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $age = $_POST['age'];

    $conn->query("CALL edit_doctor(
        $id,
        '$name',
        $age,
        '{$data['gender']}',
        '{$data['specialization']}',
        '{$data['phone']}',
        '{$data['email']}',
        {$data['department_id']},
        {$data['salary']}
    )");

    header("Location: view_doctors.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Doctor</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #eef4ff;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 500px;
            margin: auto;
        }

        .back {
            text-decoration: none;
            color: #0d6efd;
            display: inline-block;
            margin-bottom: 15px;
        }

        h2 {
            text-align: center;
            color: #0d6efd;
            margin-bottom: 10px;
        }

        .desc {
            text-align: center;
            color: #555;
            margin-bottom: 20px;
        }

        .form-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
        }

        label {
            display: block;
            margin-top: 12px;
            margin-bottom: 5px;
            font-weight: 500;
        }

        input {
            width: 100%;
            padding: 10px;
            border-radius: 6px;
            border: 1px solid #ccc;
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 10px;
            background: #0d6efd;
            color: white;
            border: none;
            border-radius: 6px;
        }
    </style>
</head>

<body>

<div class="container">

<a href="view_doctors.php" class="back">← Back to Doctors</a>

<h2>✏️ Edit Doctor</h2>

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