<!DOCTYPE html>
<html>
<head>
    <title>Doctor Form</title>

    <!-- Google Font -->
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

        /* Form Card */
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
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 5px rgba(13,110,253,0.3);
        }

        button {
            width: 100%;
            margin-top: 20px;
            padding: 10px;
            background: #0d6efd;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #084298;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- Back -->
    <a href="view_doctors.php" class="back">← Back to Doctors</a>

    <h2>👨‍⚕️ Add / Edit Doctor</h2>
    <p class="desc">Fill in the details to add or update doctor information.</p>

    <div class="form-card">
        <form method="POST">

            <label>Name</label>
            <input type="text" name="name" required>

            <label>Age</label>
            <input type="number" name="age" required>

            <label>Gender</label>
            <input type="text" name="gender">

            <label>Specialization</label>
            <input type="text" name="specialization">

            <label>Phone</label>
            <input type="text" name="phone">

            <label>Email</label>
            <input type="email" name="email">

            <label>Department ID</label>
            <input type="number" name="department_id">

            <label>Salary</label>
            <input type="number" name="salary">

            <button type="submit">Submit</button>

        </form>
    </div>

</div>

</body>
</html>