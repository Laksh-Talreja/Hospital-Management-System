<!DOCTYPE html>
<html>
<head>
    <title>Department Form</title>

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

        input:focus {
            border-color: #0dcaf0;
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

<h2>🏢 Add Department</h2>

<div class="form-card">
<form method="POST">

<label>Name</label>
<input type="text" name="name">

<label>Location</label>
<input type="text" name="location">

<button type="submit">Submit</button>

</form>
</div>

</div>

</body>
</html>