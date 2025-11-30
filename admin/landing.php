<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal | Fuel Subsidy</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Government Administrator Portal</h1>
    </header>

    <main>
        <div class="container">
            <div class="card">
                <h2>Responsibilities</h2>
                <p class="info-text">
                    Monitor citizen eligibility, control station coverage, review transactions, and
                    approve quota resets. Access restricted to authorized Ministry personnel only.
                </p>
                <ul style="padding-left: 1rem; margin: 0;">
                    <li>Manage citizens, vehicles, and stations</li>
                    <li>Audit transactions and fraud flags</li>
                    <li>Adjust subsidy quotas and policies</li>
                </ul>
            </div>

            <div class="card">
                <h2>Access</h2>
                <a href="login.php" class="btn">Admin Login</a>
                <a href="register.php" class="btn">Request Admin Account</a>
                <a href="../index.html" class="btn">Back to Home</a>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Fuel Subsidy Management System</p>
    </footer>
</body>
</html>

