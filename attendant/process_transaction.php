<?php
session_start();
if (!isset($_SESSION['attendant_id'])) {
    header("Location: login.php");
    exit();
}

include '../db.php';

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

// Get form data
$qr_code_data = $_POST['qr_code_data'];
$liters_requested = (float)$_POST['liters'];
$fuel_type = $_POST['fuel_type'] ?? 'RON95';
$station_id = $_SESSION['station_id'];

// Pricing constants
$subsidized_price = 1.99;
$market_price = 2.65;

// Parse QR code data
parse_str($qr_code_data, $qr_data);
$citizen_id = $qr_data['citizen_id'];

// Get citizen data
$sql = "SELECT * FROM citizens WHERE id = '$citizen_id'";
$result = $conn->query($sql);
$citizen = $result->fetch_assoc();

// --- Malaysian RON95 Subsidy Validation ---
$eligible = true;
$fraud = false;
$error_message = "";
$quota_available = $citizen['monthly_fuel_quota'] - $citizen['used_fuel_quota'];

// Rule 1: Check eligibility status
if (!$citizen['eligibility_status']) {
    $eligible = false;
    $error_message = "Citizen is not eligible for RON95 subsidy.";
}

// Rule 2: Check if license is still valid
if (strtotime($citizen['driving_license_expiry']) <= time()) {
    $eligible = false;
    $error_message = "Driving license has expired. Please renew to continue receiving subsidies.";
}

// Rule 3: Check monthly quota availability
if ($quota_available <= 0) {
    $eligible = false;
    $error_message = "Monthly quota of 300L has been exhausted. Market rate applies.";
}

// Rule 4: Only RON95 is subsidized
if ($fuel_type !== 'RON95') {
    $eligible = false;
    $error_message = "Subsidy only applies to RON95 fuel.";
}

// Calculate pricing
$subsidized_liters = min($liters_requested, $quota_available);
$market_rate_liters = max(0, $liters_requested - $quota_available);

$subsidized_amount = $subsidized_liters * $subsidized_price;
$market_amount = $market_rate_liters * $market_price;
$total_amount = $subsidized_amount + $market_amount;
$subsidy_applied = $subsidized_liters * ($market_price - $subsidized_price);

// Get a vehicle for the transaction
$sql = "SELECT vehicle_id FROM vehicles WHERE owner_id = '$citizen_id' LIMIT 1";
$vehicle_result = $conn->query($sql);
$vehicle = $vehicle_result->fetch_assoc();
$vehicle_id = $vehicle['vehicle_id'];

// --- Fraud Detection ---
// New Rules:
// 1) Refuel > 80L in a single transaction -> fraud
// 2) Refuel > 80L per day per car        -> fraud
// 3) Refuel > 160L per day per person    -> fraud
// Additionally, any citizen with prior fraud-flagged transactions is blocked.

$fraud_rules_violated = array(); // Track which specific rules were violated

// Check if citizen already has a fraud history
$sql = "
    SELECT COUNT(*) AS fraud_count
    FROM transactions
    WHERE citizen_id = '$citizen_id'
      AND fraud_flag = 1
";
$fraud_history_result = $conn->query($sql);
$fraud_history_row = $fraud_history_result->fetch_assoc();
if ($fraud_history_row['fraud_count'] > 0) {
    $fraud = true;
    $fraud_rules_violated[] = "Prior fraud history detected";
}

// Rule 1: single transaction over 80L
if ($liters_requested > 80) {
    $fraud = true;
    $fraud_rules_violated[] = "Single transaction exceeds 80L limit (requested: " . $liters_requested . "L)";
}

// Rule 2: per day per car (vehicle)
$sql = "
    SELECT COALESCE(SUM(liters_purchased), 0) AS total_liters
    FROM transactions
    WHERE vehicle_id = '$vehicle_id'
      AND DATE(timestamp) = CURDATE()
      AND fraud_flag = 0
";
$vehicle_day_result = $conn->query($sql);
$vehicle_day_row = $vehicle_day_result->fetch_assoc();
$vehicle_total_today = $vehicle_day_row['total_liters'] + $liters_requested;

if ($vehicle_total_today > 80) {
    $fraud = true;
    $fraud_rules_violated[] = "Daily limit per vehicle exceeded (total today: " . $vehicle_total_today . "L, limit: 80L)";
}

// Rule 3: per day per person (all cars for this citizen)
$sql = "
    SELECT COALESCE(SUM(liters_purchased), 0) AS total_liters
    FROM transactions
    WHERE citizen_id = '$citizen_id'
      AND DATE(timestamp) = CURDATE()
      AND fraud_flag = 0
";
$citizen_day_result = $conn->query($sql);
$citizen_day_row = $citizen_day_result->fetch_assoc();
$citizen_total_today = $citizen_day_row['total_liters'] + $liters_requested;

if ($citizen_total_today > 160) {
    $fraud = true;
    $fraud_rules_violated[] = "Daily limit per person exceeded (total today: " . $citizen_total_today . "L, limit: 160L)";
}

// Record transaction with comprehensive Malaysian subsidy data (even if fraud, for audit trail)
$stmt = $conn->prepare("INSERT INTO transactions (citizen_id, vehicle_id, station_id, fuel_type, liters_purchased, price_per_liter, subsidized_price, market_price, total_amount, subsidy_applied, quota_used, eligibility_status, fraud_flag) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

$effective_price = $total_amount / $liters_requested;
$quota_used = $subsidized_liters;

$stmt->bind_param("iiisdddddddii", $citizen_id, $vehicle_id, $station_id, $fuel_type, $liters_requested, $effective_price, $subsidized_price, $market_price, $total_amount, $subsidy_applied, $quota_used, $eligible, $fraud);

if ($stmt->execute()) {
    $transaction_id = $conn->insert_id;
    
    if ($fraud) {
        // Log fraud with specific rule violations
        $rule_violated = implode("; ", $fraud_rules_violated);
        $fraud_log_stmt = $conn->prepare("INSERT INTO fraud_logs (citizen_id, transaction_id, rule_violated) VALUES (?, ?, ?)");
        $fraud_log_stmt->bind_param("iis", $citizen_id, $transaction_id, $rule_violated);
        $fraud_log_stmt->execute();
        $fraud_log_stmt->close();
        
        // Block transaction - do NOT update quota or record subsidy
        $error_message = "Transaction blocked: fraud rules triggered. " . $rule_violated;
    } else {
        // Only update quota and record subsidy if no fraud detected
        // Update citizen's used quota
        if ($subsidized_liters > 0) {
            $new_used_quota = $citizen['used_fuel_quota'] + $subsidized_liters;
            $update_stmt = $conn->prepare("UPDATE citizens SET used_fuel_quota = ? WHERE id = ?");
            $update_stmt->bind_param("di", $new_used_quota, $citizen_id);
            $update_stmt->execute();
            $update_stmt->close();
            
            // Record subsidy usage
            $month_year = date('Y-m');
            $quota_remaining = $citizen['monthly_fuel_quota'] - $new_used_quota;
            
            $subsidy_stmt = $conn->prepare("INSERT INTO subsidy_records (citizen_id, transaction_id, month_year, litres_used, quota_remaining, subsidy_amount) VALUES (?, ?, ?, ?, ?, ?)");
            $subsidy_stmt->bind_param("iisddd", $citizen_id, $transaction_id, $month_year, $subsidized_liters, $quota_remaining, $subsidy_applied);
            $subsidy_stmt->execute();
            $subsidy_stmt->close();
        }

        $message = "Transaction processed successfully.";
    }
    $stmt->close();
} else {
    $error_message = "Error processing transaction: " . $conn->error;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transaction Status</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Transaction Status</h1>
    </header>

    <main>
        <div class="container">
            <div class="card">
                <?php if (isset($message)): ?>
                    <p style="color: green;"><?php echo $message; ?></p>
                <?php endif; ?>
                <?php if (isset($error_message)): ?>
                    <p style="color: red;"><?php echo $error_message; ?></p>
                <?php endif; ?>
                <a href="dashboard.php" class="btn">New Transaction</a>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Fuel Subsidy Management System</p>
    </footer>
</body>
</html>
