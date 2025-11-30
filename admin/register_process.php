<?php
include '../db.php';

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$permissions = $_POST['permissions'];

// Insert admin data
$sql = "INSERT INTO admins (name, password, permissions) VALUES ('$name', '$password', '$permissions')";

if ($conn->query($sql) === TRUE) {
  echo "New admin created successfully<br>";
  header("Location: login.php");
} else {
  echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>
