<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Welcome, <?php echo $_SESSION['admin_name']; ?></h1>
        <a href="logout.php" class="btn">Logout</a>
    </header>

    <main>
        <div class="container">
            <div class="card">
                <h2>Management</h2>
                <a href="citizens.php" class="btn">Manage Citizens</a>
                <a href="vehicles.php" class="btn">Manage Vehicles</a>
                <a href="stations.php" class="btn">Manage Gas Stations</a>
                <a href="attendants.php" class="btn">Manage Attendants</a>
                <a href="transactions.php" class="btn">View Transactions</a>
                <a href="quota_management.php" class="btn">Quota Management</a>
            </div>
            <div class="card">
                <h2>Fraud Detection</h2>
                <a href="fraud_logs.php" class="btn">View Fraud Logs</a>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Fuel Subsidy Management System</p>
    </footer>
</body>
</html>
