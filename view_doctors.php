<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Doctors</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #eef4ff;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        /* Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .header h2 {
            color: #0d6efd;
        }

        .header a {
            text-decoration: none;
            padding: 8px 15px;
            border-radius: 6px;
            background: #0d6efd;
            color: white;
            transition: 0.3s;
        }

        .header a:hover {
            background: #084298;
        }

        /* Add Button */
        .add-btn {
            margin-bottom: 15px;
            display: inline-block;
            background: #198754;
            color: white;
            padding: 8px 15px;
            border-radius: 6px;
            text-decoration: none;
        }

        .add-btn:hover {
            background: #146c43;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        th {
            background: #0d6efd;
            color: white;
            padding: 12px;
        }

        td {
            padding: 10px;
            text-align: center;
        }

        tr:nth-child(even) {
            background: #f2f6ff;
        }

        tr:hover {
            background: #e2ecff;
        }

        /* Action Buttons */
        .edit-btn {
            background: #0d6efd;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            text-decoration: none;
        }

        .edit-btn:hover {
            background: #084298;
        }

        .delete-btn {
            background: #dc3545;
            color: white;
            padding: 5px 10px;
            border-radius: 5px;
            text-decoration: none;
            margin-left: 5px;
        }

        .delete-btn:hover {
            background: #a71d2a;
        }

        .back {
            display: inline-block;
            margin-bottom: 15px;
            text-decoration: none;
            color: #0d6efd;
        }

        .desc {
            color: #555;
            margin-bottom: 15px;
        }
    </style>
</head>

<body>

<div class="container">

    <!-- Back -->
    <a href="index.php" class="back"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>

    <!-- Header -->
    <div class="header">
        <h2>👨‍⚕️ Manage Doctors</h2>
    </div>

    <p class="desc">View, add, update, and manage doctor records.</p>

    <a href="add_doctor.php" class="add-btn"><i class="fas fa-plus"></i> Add Doctor</a>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Specialization</th>
            <th>Actions</th>
        </tr>

        <?php
        $result = $conn->query("SELECT * FROM doctors");

        while($row = $result->fetch_assoc()){
            echo "<tr>
                <td>{$row['doctor_id']}</td>
                <td>{$row['name']}</td>
                <td>{$row['specialization']}</td>
                <td>
                    <a class='edit-btn' href='edit_doctor.php?id={$row['doctor_id']}'>Edit</a>
                    <a class='delete-btn' href='delete_doctor.php?id={$row['doctor_id']}'>Delete</a>
                </td>
            </tr>";
        }
        ?>
    </table>

</div>

</body>
</html>