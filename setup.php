<?php
$servername = "localhost";
$username = "root";
$password = "";

// Create connection
$conn = new mysqli($servername, $username, $password);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Create database
$sql = "CREATE DATABASE IF NOT EXISTS hro_db";
if ($conn->query($sql) === TRUE) {
  echo "Database 'hro_db' created successfully.<br>";
} else {
  echo "Error creating database: " . $conn->error . "<br>";
}

$conn->select_db("hro_db");

// sql to create table
$sql = "CREATE TABLE IF NOT EXISTS members (
id INT(6) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
ref_no VARCHAR(50),
full_name VARCHAR(150) NOT NULL,
address TEXT,
contact_no VARCHAR(20),
nic_no VARCHAR(20),
status VARCHAR(100),
dob DATE,
introducer VARCHAR(100),
ic_issue_date DATE,
ic_exp_date DATE,
vip_pass VARCHAR(50),
created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
  echo "Table 'members' created successfully.<br>";
} else {
  echo "Error creating table: " . $conn->error . "<br>";
}

$conn->close();
echo "<br><a href='index.php'>Go to Dashboard</a>";
?>
