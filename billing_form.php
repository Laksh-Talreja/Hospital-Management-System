<!DOCTYPE html>
<html>
<head>
    <title>Billing Form</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #fff4e6;
            padding: 20px;
        }

        .container {
            max-width: 500px;
            margin: auto;
        }

        .back {
            color: #fd7e14;
            text-decoration: none;
        }

        h2 {
            text-align: center;
            color: #fd7e14;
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
            border-color: #fd7e14;
        }

        button {
            width: 100%;
            margin-top: 15px;
            padding: 10px;
            background: #fd7e14;
            color: white;
            border: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

<a href="view_billing.php" class="back">← Back</a>

<h2>💰 Add / Edit Billing</h2>

<div class="form-card">
<form method="POST">

<label>Patient ID</label>
<input type="number" name="patient_id">

<label>Appointment ID</label>
<input type="number" name="appointment_id">

<label>Amount</label>
<input type="number" name="amount">

<label>Status</label>
<input type="text" name="status">

<label>Date</label>
<input type="date" name="date">

<button type="submit">Submit</button>

</form>
</div>

</div>

</body>
</html>