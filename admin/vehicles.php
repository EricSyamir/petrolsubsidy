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

// Get all vehicles
$sql = "SELECT vehicles.*, citizens.name AS owner_name FROM vehicles
        JOIN citizens ON vehicles.owner_id = citizens.id";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Vehicles</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Manage Vehicles</h1>
        <a href="dashboard.php" class="btn">Back to Dashboard</a>
    </header>

    <main>
        <div class="container">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Owner</th>
                        <th>Registration Number</th>
                        <th>Type</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            echo "<tr>";
                            echo "<td>" . $row["vehicle_id"] . "</td>";
                            echo "<td>" . $row["owner_name"] . "</td>";
                            echo "<td>" . $row["registration_number"] . "</td>";
                            echo "<td>" . $row["type"] . "</td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='4'>No vehicles found.</td></tr>";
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
