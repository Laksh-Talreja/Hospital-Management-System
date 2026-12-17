<!DOCTYPE html>
<html>
<head>
    <title>Patient Form</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #eafaf1;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 500px;
            margin: auto;
        }

        .back {
            text-decoration: none;
            color: #198754;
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

        input:focus {
            border-color: #198754;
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

<h2>🧑 Add / Edit Patient</h2>

<div class="form-card">
<form method="POST">

<label>Name</label>
<input type="text" name="name" required>

<label>Age</label>
<input type="number" name="age">

<label>Gender</label>
<input type="text" name="gender">

<label>Phone</label>
<input type="text" name="phone">

<label>Address</label>
<input type="text" name="address">

<label>Disease</label>
<input type="text" name="disease">

<label>Doctor ID</label>
<input type="number" name="doctor_id">

<button type="submit">Submit</button>

</form>
</div>

</div>

</body>
</html>