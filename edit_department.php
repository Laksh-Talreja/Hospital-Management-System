<?php
include 'db.php';

$id = $_GET['id'];
$data = $conn->query("SELECT * FROM departments WHERE department_id=$id")->fetch_assoc();

if ($_POST) {
    $name = $_POST['name'];

    $conn->query("CALL edit_department(
        $id,
        '$name',
        '{$data['location']}'
    )");

    header("Location: view_departments.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Department</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #e6fffb;
            padding: 20px;
        }

        .container {
            max-width: 500px;
            margin: auto;
        }

        .back {
            color: #0dcaf0;
            text-decoration: none;
        }

        h2 {
            text-align: center;
            color: #0dcaf0;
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
            background: #0dcaf0;
            color: white;
            border: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

<a href="view_departments.php" class="back">← Back</a>

<h2>✏️ Edit Department</h2>

<div class="form-card">
<form method="POST">

<label>Name</label>
<input type="text" name="name" value="<?= $data['department_name'] ?>">

<button type="submit">Update</button>

</form>
</div>

</div>

</body>
</html>