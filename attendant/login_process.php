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
$attendant_id = $_POST['attendant_id'];
$password = $_POST['password'];

// Check if attendant exists
$sql = "SELECT * FROM attendants WHERE attendant_id = '$attendant_id'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  if (password_verify($password, $row['password'])) {
    $_SESSION['attendant_id'] = $row['attendant_id'];
    $_SESSION['attendant_name'] = $row['name'];
    $_SESSION['station_id'] = $row['station_id'];
    header("Location: dashboard.php");
  } else {
    echo "Invalid password.";
  }
} else {
  echo "Attendant not found.";
}

$conn->close();
?>
