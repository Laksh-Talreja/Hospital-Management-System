<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Departments</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #e6fffb;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .back {
            text-decoration: none;
            color: #0dcaf0;
        }

        h2 {
            color: #0dcaf0;
        }

        .desc {
            color: #555;
            margin-bottom: 15px;
        }

        .add-btn {
            background: #0dcaf0;
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
        }

        .add-btn:hover {
            background: #0aa2c0;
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
            background: #0dcaf0;
            color: white;
            padding: 12px;
        }

        td {
            padding: 10px;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #f0fffe;
        }

        tr:hover {
            background: #d6f7ff;
        }

        .edit-btn {
            background: #0dcaf0;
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
        }
    </style>
</head>

<body>

<div class="container">

<a href="index.php" class="back">← Back to Dashboard</a>

<h2>🏢 Manage Departments</h2>
<p class="desc">View and manage hospital departments.</p>

<a href="add_department.php" class="add-btn">+ Add Department</a>

<table>
<tr>
<th>ID</th><th>Name</th><th>Location</th><th>Actions</th>
</tr>

<?php
$result = $conn->query("SELECT * FROM departments");
while($row = $result->fetch_assoc()){
    echo "<tr>
    <td>{$row['department_id']}</td>
    <td>{$row['department_name']}</td>
    <td>{$row['location']}</td>
    <td>
        <a class='edit-btn' href='edit_department.php?id={$row['department_id']}'>Edit</a>
        <a class='delete-btn' href='delete_department.php?id={$row['department_id']}'>Delete</a>
    </td>
    </tr>";
}
?>
</table>

</div>

</body>
</html>