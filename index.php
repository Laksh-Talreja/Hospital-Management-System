<!DOCTYPE html>
<html>
<head>
    <title>Hospital System</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(to right, #dff6f5, #f8ffff);
        }

        nav {
            position: fixed;
            top: 0;
            width: 100%;
            background: #0097a7;
            padding: 18px;
            text-align: center;
            z-index: 1000;
        }

        nav h2 {
            color: white;
            font-weight: 600;
        }

        .container {
            padding: 140px 40px 40px;
            text-align: center;
        }

        h1 {
            font-size: 30px;
            margin-bottom: 10px;
            color: #333;
        }

        p {
            color: #555;
            margin-bottom: 35px;
        }

        /* GRID */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            max-width: 1100px;
            margin: auto;
        }

        /* CARD BASE */
        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 6px 15px rgba(0,0,0,0.1);
            position: relative;
            transition: 0.3s;
            text-align: left;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        /* NUMBER BADGE */
        .badge {
            position: absolute;
            top: 12px;
            right: 12px;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #0097a7;
            color: white;
            font-size: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        /* ICON */
        .card i {
            font-size: 26px;
            margin-bottom: 10px;
        }

        .card h3 {
            margin-bottom: 5px;
            color: #333;
        }

        .card small {
            display: block;
            color: #777;
            margin-bottom: 12px;
        }

        .card a {
            display: inline-block;
            padding: 8px 14px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            transition: 0.3s;
        }

        /* LEFT BORDER COLORS */
        .d1 { border-left: 6px solid #4dabf7; }
        .d2 { border-left: 6px solid #1c7ed6; }
        .d3 { border-left: 6px solid #20c997; }
        .d4 { border-left: 6px solid #845ef7; }
        .d5 { border-left: 6px solid #fd7e14; }

        /* BUTTON COLORS MATCH */
        .d1 a { background: #4dabf7; }
        .d2 a { background: #1c7ed6; }
        .d3 a { background: #20c997; }
        .d4 a { background: #845ef7; }
        .d5 a { background: #fd7e14; }

        .card a:hover {
            opacity: 0.85;
        }

    </style>
</head>

<body>

<nav>
    <h2>🏥 Hospital Management System</h2>
</nav>

<div class="container">

    <h1>Welcome to Hospital Management System</h1>
    <p>Manage hospital operations in a clean and organized workflow</p>

    <div class="cards">

        <!-- 1 Departments -->
        <div class="card d1">
            <div class="badge">1</div>
            <i class="fas fa-hospital"></i>
            <h3>Departments</h3>
            <small>Start here</small>
            <a href="view_departments.php">Manage</a>
        </div>

        <!-- 2 Doctors -->
        <div class="card d2">
            <div class="badge">2</div>
            <i class="fas fa-user-md"></i>
            <h3>Doctors</h3>
            <small>Next</small>
            <a href="view_doctors.php">Manage</a>
        </div>

        <!-- 3 Patients -->
        <div class="card d3">
            <div class="badge">3</div>
            <i class="fas fa-user-injured"></i>
            <h3>Patients</h3>
            <small>Next</small>
            <a href="view_patients.php">Manage</a>
        </div>

        <!-- 4 Appointments -->
        <div class="card d4">
            <div class="badge">4</div>
            <i class="fas fa-calendar-check"></i>
            <h3>Appointments</h3>
            <small>Continue</small>
            <a href="view_appointments.php">Manage</a>
        </div>

        <!-- 5 Billing -->
        <div class="card d5">
            <div class="badge">5</div>
            <i class="fas fa-file-invoice-dollar"></i>
            <h3>Billing</h3>
            <small>Final step</small>
            <a href="view_billing.php">Manage</a>
        </div>

    </div>

</div>

</body>
</html>