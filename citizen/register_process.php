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
$name = $_POST['name'];
$dob = $_POST['dob'];
$phone = $_POST['phone'];
$email = $_POST['email'];
$address = $_POST['address'];
$license_number = $_POST['license_number'] ?? $mykad;
$license_expiry = $_POST['license_expiry'];
$income_bracket = $_POST['income_bracket'] ?? 'B40';
$vehicle_reg = $_POST['vehicle_reg'];
$vehicle_type = $_POST['vehicle_type'];
$is_malaysian = isset($_POST['malaysian_citizen']) ? 1 : 0;

// Validate dates
$dobDate = DateTime::createFromFormat('Y-m-d', $dob);
$licenseExpiryDate = DateTime::createFromFormat('Y-m-d', $license_expiry);
$today = new DateTime();

if (!$dobDate) {
  $_SESSION['registration_error'] = "Invalid date of birth supplied.";
  header("Location: register.php");
  exit();
}

if (!$licenseExpiryDate) {
  $_SESSION['registration_error'] = "Invalid license expiry date supplied.";
  header("Location: register.php");
  exit();
}

if ($licenseExpiryDate <= $today) {
  $_SESSION['registration_error'] = "Driving license has expired. Please renew before registering.";
  header("Location: register.php");
  exit();
}

$age = $today->diff($dobDate)->y;
$isAdult = $age >= 18;
$hasValidLicense = ($licenseExpiryDate > $today);
$isEligibleIncome = in_array($income_bracket, ['B40', 'M40']); // T20 excluded from subsidy

// Set quota reset date to next month's first day
$nextMonth = new DateTime('first day of next month');
$quotaResetDate = $nextMonth->format('Y-m-d');

// Determine eligibility
$eligibility = ($isAdult && $hasValidLicense && $is_malaysian && $isEligibleIncome) ? 1 : 0;

$eligibilityMessage = $eligibility
  ? "Registration successful! You are eligible for RON95 subsidy (300L/month at RM1.99/L)."
  : "Registration saved. Note: Subsidies require Malaysian citizenship, age 18+, valid license, and B40/M40 income bracket.";

// Insert citizen data with comprehensive fields
$stmt = $conn->prepare("INSERT INTO citizens (mykad_number, name, dob, phone_number, email, address, driving_license_number, driving_license_expiry, income_bracket, quota_reset_date, has_driving_license, eligibility_status, is_malaysian_citizen) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
$stmt->bind_param("ssssssssssiis", $mykad, $name, $dob, $phone, $email, $address, $license_number, $license_expiry, $income_bracket, $quotaResetDate, $hasValidLicense, $eligibility, $is_malaysian);
$citizenSaved = $stmt->execute();

if ($citizenSaved) {
  $citizen_id = $conn->insert_id;

  // Re-evaluate eligibility in SQL with comprehensive Malaysian criteria
  $eligibilityStmt = $conn->prepare(
    "UPDATE citizens 
     SET eligibility_status = CASE 
       WHEN TIMESTAMPDIFF(YEAR, dob, CURDATE()) >= 18 
            AND has_driving_license = 1 
            AND driving_license_expiry > CURDATE()
            AND is_malaysian_citizen = 1
            AND income_bracket IN ('B40', 'M40')
       THEN 1 
       ELSE 0 
     END 
     WHERE id = ?"
  );
  $eligibilityStmt->bind_param("i", $citizen_id);
  $eligibilityStmt->execute();
  $eligibilityStmt->close();

  // Insert vehicle data
  $vehicleStmt = $conn->prepare("INSERT INTO vehicles (owner_id, registration_number, type) VALUES (?, ?, ?)");
  $vehicleStmt->bind_param("iss", $citizen_id, $vehicle_reg, $vehicle_type);

  if ($vehicleStmt->execute()) {
    $vehicleStmt->close();
    $stmt->close();
    $conn->close();
    $_SESSION['registration_notice'] = "New citizen and vehicle created successfully. " . $eligibilityMessage;
    header("Location: login.php");
    exit();
  } else {
    $vehicleStmt->close();
    $stmt->close();
    $conn->close();
    $_SESSION['registration_error'] = "Unable to save vehicle details. Please try again.";
    header("Location: register.php");
    exit();
  }
} else {
  $stmt->close();
  $conn->close();
  $_SESSION['registration_error'] = "Unable to save citizen details. Please try again.";
  header("Location: register.php");
  exit();
}
?>
