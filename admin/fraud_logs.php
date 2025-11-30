<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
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

// Get all fraud logs
$sql = "SELECT fraud_logs.*, citizens.name AS citizen_name, transactions.transaction_id FROM fraud_logs
        JOIN citizens ON fraud_logs.citizen_id = citizens.id
        JOIN transactions ON fraud_logs.transaction_id = transactions.transaction_id";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fraud Logs</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Fraud Logs</h1>
        <a href="dashboard.php" class="btn">Back to Dashboard</a>
    </header>

    <main>
        <div class="container">
            <table>
                <thead>
                    <tr>
                        <th>Log ID</th>
                        <th>Citizen Name</th>
                        <th>Transaction ID</th>
                        <th>Rule Violated</th>
                        <th>Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row["log_id"] . "</td>";
                            echo "<td>" . $row["citizen_name"] . "</td>";
                            echo "<td>" . $row["transaction_id"] . "</td>";
                            echo "<td>" . $row["rule_violated"] . "</td>";
                            echo "<td>" . $row["timestamp"] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='5'>No fraud logs found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Fuel Subsidy Management System</p>
    </footer>
</body>
</html>
