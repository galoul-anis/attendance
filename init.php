<?php
// Anis Galloul
$dbLocalhost = mysqli_connect("localhost", "root", "")
    or die("Could not connect: " . mysqli_connect_error());

$sql = "CREATE DATABASE IF NOT EXISTS attendance";
if (mysqli_query($dbLocalhost, $sql)) {
    echo "<p>Database attendance created successfully.</p>";
} else {
    echo "<p>Error creating database: " . mysqli_error($dbLocalhost) . "</p>";
}

mysqli_select_db($dbLocalhost, "attendance")
    or die("Could not find database: " . mysqli_error($dbLocalhost));

$sql = "CREATE TABLE IF NOT EXISTS user_account (
    user_id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    role ENUM('student', 'prof', 'admin') NOT NULL
)";
if (mysqli_query($dbLocalhost, $sql)) {
    echo "<p>Table user_account created successfully.</p>";
} else {
    echo "<p>Error creating table user_account: " . mysqli_error($dbLocalhost) . "</p>";
}

// table used by the AJAX call (Tutorial 3 Ex 7)
$sql = "CREATE TABLE IF NOT EXISTS attendance_record (
    id INT PRIMARY KEY AUTO_INCREMENT,
    student_id VARCHAR(20) NOT NULL,
    session_number INT NOT NULL,
    present TINYINT(1) NOT NULL DEFAULT 0,
    participated TINYINT(1) NOT NULL DEFAULT 0
)";
if (mysqli_query($dbLocalhost, $sql)) {
    echo "<p>Table attendance_record created successfully.</p>";
} else {
    echo "<p>Error creating table attendance_record: " . mysqli_error($dbLocalhost) . "</p>";
}

mysqli_close($dbLocalhost);
?>
