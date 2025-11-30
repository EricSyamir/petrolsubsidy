<?php
session_start();
include '../db.php';

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$password = $_POST['password'];

// Check if admin exists
$sql = "SELECT * FROM admins WHERE name = '$name'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  if (password_verify($password, $row['password'])) {
    $_SESSION['admin_id'] = $row['admin_id'];
    $_SESSION['admin_name'] = $row['name'];
    header("Location: dashboard.php");
  } else {
    echo "Invalid password.";
  }
} else {
  echo "Admin not found.";
}

$conn->close();
?>
