-- Departments
CREATE TABLE departments (
    department_id INT AUTO_INCREMENT PRIMARY KEY,
    department_name VARCHAR(100),
    location VARCHAR(100)
);

-- Doctors
CREATE TABLE doctors (
    doctor_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    age INT,
    gender VARCHAR(10),
    specialization VARCHAR(100),
    phone VARCHAR(20),
    email VARCHAR(100),
    department_id INT,
    salary DECIMAL(10,2),
    FOREIGN KEY (department_id) REFERENCES departments(department_id)
);

-- Patients
CREATE TABLE patients (
    patient_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    age INT,
    gender VARCHAR(10),
    phone VARCHAR(20),
    address TEXT,
    disease VARCHAR(100),
    doctor_id INT,
    FOREIGN KEY (doctor_id) REFERENCES doctors(doctor_id)
);

-- Appointments
CREATE TABLE appointments (
    appointment_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT,
    doctor_id INT,
    appointment_date DATE,
    appointment_time TIME,
    status VARCHAR(50),
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id),
    FOREIGN KEY (doctor_id) REFERENCES doctors(doctor_id)
);

-- Billing
CREATE TABLE billing (
    bill_id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT,
    appointment_id INT,
    total_amount DECIMAL(10,2),
    payment_status VARCHAR(50),
    payment_date DATE,
    FOREIGN KEY (patient_id) REFERENCES patients(patient_id),
    FOREIGN KEY (appointment_id) REFERENCES appointments(appointment_id)
);

-- ============================================
-- HOSPITAL MANAGEMENT SYSTEM (MYSQL VERSION)
-- ============================================

DELIMITER $$

-- ============================================
-- DEPARTMENT
-- ============================================

CREATE PROCEDURE add_department(IN dept_name VARCHAR(100), IN loc VARCHAR(100))
BEGIN
    INSERT INTO departments (department_name, location)
    VALUES (dept_name, loc);
END $$

CREATE PROCEDURE edit_department(IN dept_id INT, IN dept_name VARCHAR(100), IN loc VARCHAR(100))
BEGIN
    UPDATE departments
    SET department_name = dept_name, location = loc
    WHERE department_id = dept_id;
END $$

CREATE PROCEDURE view_departments()
BEGIN
    SELECT * FROM departments;
END $$

CREATE PROCEDURE delete_department(IN dept_id INT)
BEGIN
    DELETE FROM departments WHERE department_id = dept_id;
END $$

-- ============================================
-- DOCTORS
-- ============================================

CREATE PROCEDURE add_doctor(
    IN d_name VARCHAR(100),
    IN d_age INT ,
    IN d_gender VARCHAR(10),
    IN d_spec VARCHAR(100),
    IN d_phone VARCHAR(20),
    IN d_email VARCHAR(100),
    IN dept_id INT,
    IN d_salary DECIMAL(10,2)
)
BEGIN
    INSERT INTO doctors(name, age, gender, specialization, phone, email, department_id, salary)
    VALUES(d_name, d_age, d_gender, d_spec, d_phone, d_email, dept_id, d_salary);
END $$

CREATE PROCEDURE edit_doctor(
    IN d_id INT,
    IN d_name VARCHAR(100),
    IN d_age INT,
    IN d_gender VARCHAR(10),
    IN d_spec VARCHAR(100),
    IN d_phone VARCHAR(20),
    IN d_email VARCHAR(100),
    IN dept_id INT,
    IN d_salary DECIMAL(10,2)
)
BEGIN
    UPDATE doctors
    SET name=d_name, age=d_age, gender=d_gender,
        specialization=d_spec, phone=d_phone,
        email=d_email, department_id=dept_id,
        salary=d_salary
    WHERE doctor_id=d_id;
END $$

CREATE PROCEDURE view_doctors()
BEGIN
    SELECT d.*, dep.department_name
    FROM doctors d
    JOIN departments dep ON d.department_id = dep.department_id;
END $$

CREATE PROCEDURE delete_doctor(IN d_id INT)
BEGIN
    DELETE FROM doctors WHERE doctor_id=d_id;
END $$

-- ============================================
-- PATIENTS
-- ============================================

CREATE PROCEDURE add_patient(
    IN p_name VARCHAR(100),
    IN p_age INT,
    IN p_gender VARCHAR(10),
    IN p_phone VARCHAR(20),
    IN p_address VARCHAR(200),
    IN p_disease VARCHAR(100),
    IN d_id INT
)
BEGIN
    INSERT INTO patients(name, age, gender, phone, address, disease, doctor_id)
    VALUES(p_name, p_age, p_gender, p_phone, p_address, p_disease, d_id);
END $$

CREATE PROCEDURE edit_patient(
    IN p_id INT,
    IN p_name VARCHAR(100),
    IN p_age INT,
    IN p_gender VARCHAR(10),
    IN p_phone VARCHAR(20),
    IN p_address VARCHAR(200),
    IN p_disease VARCHAR(100),
    IN d_id INT
)
BEGIN
    UPDATE patients
    SET name=p_name, age=p_age, gender=p_gender,
        phone=p_phone, address=p_address,
        disease=p_disease, doctor_id=d_id
    WHERE patient_id=p_id;
END $$

CREATE PROCEDURE view_patients()
BEGIN
    SELECT p.*, d.name AS doctor_name
    FROM patients p
    JOIN doctors d ON p.doctor_id = d.doctor_id;
END $$

CREATE PROCEDURE delete_patient(IN p_id INT)
BEGIN
    DELETE FROM patients WHERE patient_id=p_id;
END $$

-- ============================================
-- APPOINTMENTS
-- ============================================

CREATE PROCEDURE add_appointment(
    IN p_id INT,
    IN d_id INT,
    IN a_date DATE,
    IN a_time TIME,
    IN a_status VARCHAR(50)
)
BEGIN
    INSERT INTO appointments(patient_id, doctor_id, appointment_date, appointment_time, status)
    VALUES(p_id, d_id, a_date, a_time, a_status);
END $$

CREATE PROCEDURE edit_appointment(
    IN a_id INT,
    IN p_id INT,
    IN d_id INT,
    IN a_date DATE,
    IN a_time TIME,
    IN a_status VARCHAR(50)
)
BEGIN
    UPDATE appointments
    SET patient_id=p_id, doctor_id=d_id,
        appointment_date=a_date,
        appointment_time=a_time,
        status=a_status
    WHERE appointment_id=a_id;
END $$

CREATE PROCEDURE view_appointments()
BEGIN
    SELECT a.*, p.name AS patient_name, d.name AS doctor_name
    FROM appointments a
    JOIN patients p ON a.patient_id = p.patient_id
    JOIN doctors d ON a.doctor_id = d.doctor_id;
END $$

CREATE PROCEDURE delete_appointment(IN a_id INT)
BEGIN
    DELETE FROM appointments WHERE appointment_id=a_id;
END $$

-- ============================================
-- BILLING
-- ============================================

CREATE PROCEDURE add_billing(
    IN p_id INT,
    IN a_id INT,
    IN amount DECIMAL(10,2),
    IN status VARCHAR(50),
    IN pay_date DATE
)
BEGIN
    INSERT INTO billing(patient_id, appointment_id, total_amount, payment_status, payment_date)
    VALUES(p_id, a_id, amount, status, pay_date);
END $$

CREATE PROCEDURE edit_billing(
    IN b_id INT,
    IN p_id INT,
    IN a_id INT,
    IN amount DECIMAL(10,2),
    IN status VARCHAR(50),
    IN pay_date DATE
)
BEGIN
    UPDATE billing
    SET patient_id=p_id, appointment_id=a_id,
        total_amount=amount,
        payment_status=status,
        payment_date=pay_date
    WHERE bill_id=b_id;
END $$

CREATE PROCEDURE view_billing()
BEGIN
    SELECT b.*, p.name AS patient_name
    FROM billing b
    JOIN patients p ON b.patient_id = p.patient_id;
END $$

CREATE PROCEDURE delete_billing(IN b_id INT)
BEGIN
    DELETE FROM billing WHERE bill_id=b_id;
END $$

DELIMITER ;