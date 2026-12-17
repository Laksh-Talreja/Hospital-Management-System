<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Patients</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #eafaf1;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .back {
            text-decoration: none;
            color: #198754;
            display: inline-block;
            margin-bottom: 15px;
        }

        h2 {
            color: #198754;
        }

        .desc {
            color: #555;
            margin-bottom: 15px;
        }

        .add-btn {
            background: #198754;
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
        }

        .add-btn:hover {
            background: #146c43;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        th {
            background: #198754;
            color: white;
            padding: 12px;
        }

        td {
            padding: 10px;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #f2fff6;
        }

        tr:hover {
            background: #d9f5e5;
        }

        .edit-btn {
            background: #198754;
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

<h2>🧑‍🤝‍🧑 Manage Patients</h2>
<p class="desc">View, add, update and manage patient records.</p>

<a href="add_patient.php" class="add-btn">+ Add Patient</a>

<table>
<tr>
<th>ID</th><th>Name</th><th>Disease</th><th>Actions</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM patients");
while($row = $result->fetch_assoc()){
    echo "<tr>
    <td>{$row['patient_id']}</td>
    <td>{$row['name']}</td>
    <td>{$row['disease']}</td>
    <td>
        <a class='edit-btn' href='edit_patient.php?id={$row['patient_id']}'>Edit</a>
        <a class='delete-btn' href='delete_patient.php?id={$row['patient_id']}'>Delete</a>
    </td>
    </tr>";
}
?>
</table>

</div>

</body>
</html>