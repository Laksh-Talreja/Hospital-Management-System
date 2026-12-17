# Hospital Data Management System

A web-based Hospital Data Management System developed using PHP and MySQL. The application provides a centralized platform to manage hospital operations, including patient records, doctor information, departments, appointments, and billing.

## About the Project

The Hospital Data Management System is designed to simplify and organize daily hospital management tasks. It allows users to add, view, update, and delete hospital records through a user-friendly web interface.

The system uses a MySQL database to store and manage hospital information efficiently.

## Features

- **Patient Management:** Add, view, edit, and delete patient records.
- **Doctor Management:** Maintain doctor information and records.
- **Department Management:** Manage hospital departments.
- **Appointment Management:** Schedule, view, update, and delete appointments.
- **Billing Management:** Create, view, update, and manage billing records.
- **Database Integration:** Store and retrieve information using MySQL.
- **CRUD Operations:** Complete Create, Read, Update, and Delete functionality.

## Technologies Used

| Technology | Purpose |
|---|---|
| PHP | Backend development |
| MySQL | Database management |
| HTML | Web page structure |
| CSS | Interface styling |
| JavaScript | Client-side functionality |
| XAMPP | Local development server |

## Project Structure

```text
hospital/
│
├── index.php
├── db.php
├── hospital_db.sql
│
├── Patient Management
│   ├── patient_form.php
│   ├── add_patient.php
│   ├── edit_patient.php
│   └── view_patients.php
│
├── Doctor Management
│   ├── doctor_form.php
│   ├── add_doctor.php
│   ├── edit_doctor.php
│   └── view_doctors.php
│
├── Department Management
│   ├── department_form.php
│   ├── add_department.php
│   ├── edit_department.php
│   └── view_departments.php
│
├── Appointment Management
│   ├── appointment_form.php
│   ├── add_appointment.php
│   ├── edit_appointment.php
│   └── view_appointments.php
│
├── Billing Management
│   ├── billing_form.php
│   ├── add_billing.php
│   ├── edit_billing.php
│   └── view_billing.php
│
└── New/
    ├── ER & DFD.png
    └── Hospital_Data_Management_Report.docx
```

## Installation and Setup

**1. Install XAMPP**

Download and install XAMPP to run the project locally.

**2. Copy Project**

Place the `hospital` folder inside the XAMPP `htdocs` directory.

**3. Start Services**

Open XAMPP Control Panel and start:
- Apache
- MySQL

**4. Import Database**

- Open phpMyAdmin.
- Create a database.
- Import the `hospital_db.sql` file.
- Update database connection settings in `db.php` if required.

**5. Run the Application**

Open your browser and visit:

```text
http://localhost/hospital/
```

## Database

The project uses MySQL for storing hospital-related information. The database structure and tables are provided in `hospital_db.sql`.

## Main Learning Objectives

- Understanding PHP and MySQL integration.
- Implementing CRUD operations.
- Designing and managing relational databases.
- Building dynamic web applications.
- Understanding database relationships and data management.

## Project Documentation

The project also includes an ER Diagram, DFD, and Hospital Data Management Report in the `New` folder.

## Author

Developed as an academic project.

---

**Hospital Data Management System — Simplifying Hospital Operations Through Digital Management.**
