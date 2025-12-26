<?php
// seed_admin.php
// Run this file once to create the database and default admin user if they don't exist.

$servername = "localhost";
$username = "root";
$password = "";

// 1. Create Connection to MySQL (no DB yet)
$conn = new mysqli($servername, $username, $password);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 2. Create Database
$sql = "CREATE DATABASE IF NOT EXISTS hospital_booking";
if ($conn->query($sql) === TRUE) {
    echo "Database created successfully or already exists.<br>";
} else {
    die("Error creating database: " . $conn->error);
}

// 3. Select Database
$conn->select_db("hospital_booking");

// 4. Create Tables
$sql = "CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === TRUE) {
    echo "Table 'admins' created successfully.<br>";
} else {
    echo "Error creating table 'admins': " . $conn->error . "<br>";
}

$sql = "CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100) NOT NULL,
    hospital VARCHAR(100) NOT NULL,
    department VARCHAR(100) NOT NULL,
    doctor VARCHAR(100) NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time VARCHAR(50) NOT NULL,
    symptoms TEXT,
    status ENUM('pending', 'confirmed', 'cancelled') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
if ($conn->query($sql) === TRUE) {
    echo "Table 'appointments' created successfully.<br>";
} else {
    echo "Error creating table 'appointments': " . $conn->error . "<br>";
}

// 5. Insert Default Admin
$admin_user = "admin";
$admin_pass = "admin123";
$hashed_password = password_hash($admin_pass, PASSWORD_DEFAULT);

$check_admin = "SELECT * FROM admins WHERE username='$admin_user'";
$result = $conn->query($check_admin);

if ($result->num_rows == 0) {
    $sql = "INSERT INTO admins (username, password) VALUES ('$admin_user', '$hashed_password')";
    if ($conn->query($sql) === TRUE) {
        echo "Default admin created. Username: <b>admin</b>, Password: <b>admin123</b><br>";
    } else {
        echo "Error creating admin: " . $conn->error . "<br>";
    }
} else {
    echo "Default admin already exists.<br>";
}

$conn->close();
?>
