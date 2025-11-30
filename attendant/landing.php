<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendant Portal | Fuel Subsidy</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Gas Station Attendant Portal</h1>
    </header>

    <main>
        <div class="container">
            <div class="card">
                <h2>Overview</h2>
                <p class="info-text">
                    Process RON95 transactions by scanning the citizen QR code, entering liters dispensed,
                    and letting the system automatically split subsidized vs market pricing.
                </p>
                <ul style="padding-left: 1rem; margin: 0;">
                    <li>Verify the citizen's MyKad matches the QR data</li>
                    <li>Only RON95 can draw from the 300L subsidy quota</li>
                    <li>Report suspicious activity immediately</li>
                </ul>
            </div>

            <div class="card">
                <h2>Launch Tools</h2>
                <a href="login.php" class="btn">Attendant Login</a>
                <a href="../index.html" class="btn">Back to Home</a>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Fuel Subsidy Management System</p>
    </footer>
</body>
</html>

