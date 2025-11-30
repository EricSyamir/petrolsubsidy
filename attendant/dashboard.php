<?php
session_start();
if (!isset($_SESSION['attendant_id'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendant Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Welcome, <?php echo $_SESSION['attendant_name']; ?></h1>
        <a href="logout.php" class="btn">Logout</a>
    </header>

    <main>
        <div class="container">
            <div class="card">
                <h2>Process RON95 Fuel Transaction</h2>
                <div class="pricing-info">
                    <div class="price-card subsidized">
                        <h4>Subsidized Rate</h4>
                        <p><strong>RM 1.99/L</strong></p>
                        <small>For eligible citizens (within 300L quota)</small>
                    </div>
                    <div class="price-card market">
                        <h4>Market Rate</h4>
                        <p><strong>RM 2.65/L</strong></p>
                        <small>After quota exceeded or non-eligible</small>
                    </div>
                </div>
                
                <form action="process_transaction.php" method="post">
                    <label for="qr_code_data">Scan Customer QR Code:</label>
                    <input type="text" id="qr_code_data" name="qr_code_data" placeholder="citizen_id=123&vehicle_id=456" required>
                    
                    <label for="fuel_type">Fuel Type:</label>
                    <select id="fuel_type" name="fuel_type" required>
                        <option value="RON95">RON95 (Subsidized)</option>
                        <option value="RON97">RON97 (No Subsidy)</option>
                        <option value="DIESEL">Diesel (No Subsidy)</option>
                    </select>
                    
                    <label for="liters">Liters Requested:</label>
                    <input type="number" id="liters" name="liters" step="0.01" min="0.01" max="100" required>
                    
                    <p class="info-text">
                        <strong>Note:</strong> System will automatically calculate subsidized vs market rate pricing based on customer's remaining monthly quota.
                    </p>
                    
                    <button type="submit" class="btn">Process Transaction</button>
                </form>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Fuel Subsidy Management System</p>
    </footer>
</body>
</html>
