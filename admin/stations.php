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

// Handle form submission for adding new station
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $location = $_POST['location'];

    $sql = "INSERT INTO gas_stations (name, location) VALUES ('$name', '$location')";
    $conn->query($sql);
}

// Get all gas stations
$sql = "SELECT * FROM gas_stations";
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Gas Stations</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Manage Gas Stations</h1>
        <a href="dashboard.php" class="btn">Back to Dashboard</a>
    </header>

    <main>
        <div class="container">
            <div class="card">
                <h2>Add New Station</h2>
                <form action="stations.php" method="post">
                    <label for="name">Station Name:</label>
                    <input type="text" id="name" name="name" required>
                    <label for="location">Location:</label>
                    <input type="text" id="location" name="location" required>
                    <button type="submit" class="btn">Add Station</button>
                </form>
            </div>
            <div class="card">
                <h2>All Gas Stations</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Location</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $row["station_id"] . "</td>";
                                echo "<td>" . $row["name"] . "</td>";
                                echo "<td>" . $row["location"] . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='3'>No gas stations found.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2025 Fuel Subsidy Management System</p>
    </footer>
</body>
</html>
