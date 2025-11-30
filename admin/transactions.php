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

// Handle search
$search_term = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
    $search_term = $_POST['search'];
    $sql = "SELECT transactions.*, citizens.name AS citizen_name, gas_stations.name AS station_name FROM transactions
            JOIN citizens ON transactions.citizen_id = citizens.id
            JOIN gas_stations ON transactions.station_id = gas_stations.station_id
            WHERE citizens.name LIKE '%$search_term%' OR gas_stations.name LIKE '%$search_term%'
            ORDER BY timestamp DESC";
} else {
    // Get all transactions
    $sql = "SELECT transactions.*, citizens.name AS citizen_name, gas_stations.name AS station_name FROM transactions
            JOIN citizens ON transactions.citizen_id = citizens.id
            JOIN gas_stations ON transactions.station_id = gas_stations.station_id
            ORDER BY timestamp DESC";
}
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Transactions</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>All Transactions</h1>
        <a href="dashboard.php" class="btn">Back to Dashboard</a>
    </header>

    <main>
        <div class="container">
            <div class="card">
                <form action="transactions.php" method="post">
                    <input type="text" name="search" placeholder="Search by Citizen or Station" value="<?php echo $search_term; ?>">
                    <button type="submit" class="btn">Search</button>
                </form>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Citizen</th>
                        <th>Station</th>
                        <th>Amount</th>
                        <th>Date</th>
                        <th>Eligibility</th>
                        <th>Fraud Flag</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row["transaction_id"] . "</td>";
                            echo "<td>" . $row["citizen_name"] . "</td>";
                            echo "<td>" . $row["station_name"] . "</td>";
                            echo "<td>RM " . $row["amount"] . "</td>";
                            echo "<td>" . $row["timestamp"] . "</td>";
                            echo "<td>" . ($row["eligibility_status"] ? 'Eligible' : 'Not Eligible') . "</td>";
                            echo "<td>" . ($row["fraud_flag"] ? 'Yes' : 'No') . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='7'>No transactions found.</td></tr>";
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
