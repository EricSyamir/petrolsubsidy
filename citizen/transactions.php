<?php
session_start();
if (!isset($_SESSION['citizen_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'lang.php';
include '../db.php';

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$citizen_id = $_SESSION['citizen_id'];

// Get transaction data
$sql = "SELECT transactions.*, gas_stations.name AS station_name FROM transactions
        JOIN gas_stations ON transactions.station_id = gas_stations.station_id
        WHERE citizen_id = '$citizen_id'
        ORDER BY timestamp DESC";
$transactions_result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="<?php echo getLang(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('transaction_history'); ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include 'language_switcher.php'; ?>
    <header>
        <h1><?php echo t('transaction_history'); ?></h1>
        <a href="dashboard.php" class="btn"><?php echo t('back_to_dashboard'); ?></a>
    </header>

    <main>
        <div class="container">
            <table>
                <thead>
                    <tr>
                        <th><?php echo t('transaction_id'); ?></th>
                        <th><?php echo t('station'); ?></th>
                        <th><?php echo t('liters'); ?></th>
                        <th><?php echo t('total_amount'); ?></th>
                        <th><?php echo t('subsidy_applied'); ?></th>
                        <th><?php echo t('date'); ?></th>

                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($transactions_result->num_rows > 0) {
                        while($row = $transactions_result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row["transaction_id"] . "</td>";
                            echo "<td>" . $row["station_name"] . "</td>";
                            echo "<td>" . number_format($row["liters_purchased"], 2) . " L</td>";
                            echo "<td>RM " . number_format($row["total_amount"], 2) . "</td>";
                            echo "<td>RM " . number_format($row["subsidy_applied"], 2) . "</td>";
                            echo "<td>" . $row["timestamp"] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6'>" . t('no_transactions') . "</td></tr>";
                    }

                    $conn->close();
                    ?>
                </tbody>
            </table>
        </div>
    </main>

    <footer>
        <p><?php echo t('copyright'); ?></p>
    </footer>
</body>
</html>
