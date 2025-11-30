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
$mykad = $_POST['mykad'];

// Check if citizen exists
$sql = "SELECT * FROM citizens WHERE mykad_number = '$mykad'";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
  $row = $result->fetch_assoc();
  $_SESSION['citizen_id'] = $row['id'];
  $_SESSION['citizen_name'] = $row['name'];
  header("Location: dashboard.php");
} else {
  echo "Citizen not found.";
}

$conn->close();
?>
