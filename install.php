<?php
/**
 * Run this file ONCE to create database, tables, and default admin account.
 * Delete or rename this file after installation for security.
 *
 * Admin Login:
 * Username: mho_admin
 * Password: Admin123
 */
$host = 'localhost';
$user = 'root';
$pass = '';

$conn = mysqli_connect($host, $user, $pass);
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

mysqli_query($conn, "CREATE DATABASE IF NOT EXISTS mho_scheduling");
mysqli_select_db($conn, 'mho_scheduling');

// Drop old tables in correct order (child tables first)
@mysqli_query($conn, "DROP TABLE IF EXISTS appointments");
@mysqli_query($conn, "DROP TABLE IF EXISTS client");
@mysqli_query($conn, "DROP TABLE IF EXISTS staff");
@mysqli_query($conn, "DROP TABLE IF EXISTS admin");
@mysqli_query($conn, "DROP TABLE IF EXISTS users");

// Create new tables
$sql = "
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    contact VARCHAR(20),
    is_approved TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS client (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    contact VARCHAR(20),
    barangay VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NULL,
    service VARCHAR(100) NULL,
    purpose VARCHAR(255),
    status ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
    notes TEXT,
    is_for_dependent TINYINT(1) DEFAULT 0,
    dependent_name VARCHAR(100) NULL,
    dependent_relation VARCHAR(50) NULL,
    dependent_age VARCHAR(20) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES client(id) ON DELETE CASCADE
);
";

mysqli_multi_query($conn, $sql);
while (mysqli_next_result($conn)) {; }

// Create or reset admin account
$admin_user = 'mho_admin';
$admin_email = 'mho_admin@gmail.com';
$admin_pass = password_hash('Admin123', PASSWORD_DEFAULT);
$check = mysqli_query($conn, "SELECT id FROM admin WHERE username = '". mysqli_real_escape_string($conn, $admin_user) ."'");
if (mysqli_num_rows($check) == 0) {
    $stmt = mysqli_prepare($conn, "INSERT INTO admin (username, password, full_name, email) VALUES (?, ?, 'IschedMHO Admin', ?)");
    mysqli_stmt_bind_param($stmt, 'sss', $admin_user, $admin_pass, $admin_email);
    mysqli_stmt_execute($stmt);
    echo "Admin account created.<br>";
} else {
    $stmt = mysqli_prepare($conn, "UPDATE admin SET password = ?, email = ? WHERE username = ?");
    mysqli_stmt_bind_param($stmt, 'sss', $admin_pass, $admin_email, $admin_user);
    mysqli_stmt_execute($stmt);
    echo "Admin password reset to default.<br>";
}

mysqli_close($conn);
echo "<h2>Installation complete!</h2>";
echo "<p><strong>Admin login:</strong> Username: <code>mho_admin</code> | Password: <code>Admin123</code></p>";
echo "<p><a href='index.php'>Go to Home</a></p>";
echo "<p style='color:red;'>Delete or rename install.php for security.</p>";

