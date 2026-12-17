<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Appointments</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f3ecff;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .back {
            text-decoration: none;
            color: #6f42c1;
        }

        h2 {
            color: #6f42c1;
        }

        .desc {
            color: #555;
            margin-bottom: 15px;
        }

        .add-btn {
            background: #6f42c1;
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
        }

        .add-btn:hover {
            background: #5936a2;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-top: 15px;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        th {
            background: #6f42c1;
            color: white;
            padding: 12px;
        }

        td {
            padding: 10px;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #f7f2ff;
        }

        tr:hover {
            background: #e8dcff;
        }

        .edit-btn {
            background: #6f42c1;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            text-decoration: none;
        }

        .delete-btn {
            background: #dc3545;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            text-decoration: none;
        }
    </style>
</head>

<body>

<div class="container">

<a href="index.php" class="back">← Back to Dashboard</a>

<h2>📅 Manage Appointments</h2>
<p class="desc">View and manage all appointment records.</p>

<a href="add_appointment.php" class="add-btn">+ Add Appointment</a>

<table>
<tr>
    <th>Appointment ID</th>
    <th>Patient ID</th>
    <th>Patient Name</th>
    <th>Doctor ID</th>
    <th>Doctor Name</th>
    <th>Date</th>
    <th>Time</th>
    <th>Actions</th>
</tr>

<?php
$result = $conn->query("
SELECT 
    appointments.*, 
    patients.name AS patient_name, 
    doctors.name AS doctor_name
FROM appointments
JOIN patients ON appointments.patient_id = patients.patient_id
JOIN doctors ON appointments.doctor_id = doctors.doctor_id
");

while($row = $result->fetch_assoc()){
    echo "<tr>
        <td>{$row['appointment_id']}</td>
        <td>{$row['patient_id']}</td>
        <td>{$row['patient_name']}</td>
        <td>{$row['doctor_id']}</td>
        <td>{$row['doctor_name']}</td>
        <td>{$row['appointment_date']}</td>
        <td>{$row['appointment_time']}</td>
        <td>
            <a class='edit-btn' href='edit_appointment.php?id={$row['appointment_id']}'>Edit</a>
            <a class='delete-btn' href='delete_appointment.php?id={$row['appointment_id']}'>Delete</a>
        </td>
    </tr>";
}
?>
</table>

</div>

</body>
</html>