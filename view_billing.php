<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Billing</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #fff4e6;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        .back {
            text-decoration: none;
            color: #fd7e14;
        }

        h2 {
            color: #fd7e14;
        }

        .desc {
            color: #555;
            margin-bottom: 15px;
        }

        .add-btn {
            background: #fd7e14;
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
        }

        .add-btn:hover {
            background: #cc650e;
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
            background: #fd7e14;
            color: white;
            padding: 12px;
        }

        td {
            padding: 10px;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #fff8f0;
        }

        tr:hover {
            background: #ffe8cc;
        }

        .edit-btn {
            background: #fd7e14;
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

<h2>💰 Manage Billing</h2>
<p class="desc">View and manage billing records.</p>

<a href="add_billing.php" class="add-btn">+ Add Bill</a>

<table>
<tr>
    <th>Bill ID</th>
    <th>Patient ID</th>
    <th>Patient Name</th>
    <th>Amount</th>
    <th>Status</th>
    <th>Actions</th>
</tr>

<?php
$result = $conn->query("
SELECT 
    billing.*, 
    patients.name AS patient_name
FROM billing
JOIN patients ON billing.patient_id = patients.patient_id
");

while($row = $result->fetch_assoc()){
    echo "<tr>
        <td>{$row['bill_id']}</td>
        <td>{$row['patient_id']}</td>
        <td>{$row['patient_name']}</td>
        <td>{$row['total_amount']}</td>
        <td>{$row['payment_status']}</td>
        <td>
            <a class='edit-btn' href='edit_billing.php?id={$row['bill_id']}'>Edit</a>
            <a class='delete-btn' href='delete_billing.php?id={$row['bill_id']}'>Delete</a>
        </td>
    </tr>";
}
?>
</table>

</div>

</body>
</html>