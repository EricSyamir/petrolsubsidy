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

// Handle form submission for adding new attendant
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $station_id = $_POST['station_id'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO attendants (name, station_id, password) VALUES ('$name', '$station_id', '$password')";
    $conn->query($sql);
}

// Get all attendants
$sql = "SELECT attendants.*, gas_stations.name AS station_name FROM attendants
        JOIN gas_stations ON attendants.station_id = gas_stations.station_id";
$result = $conn->query($sql);

// Get all gas stations for the dropdown
$sql_stations = "SELECT * FROM gas_stations";
$stations_result = $conn->query($sql_stations);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Attendants</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Manage Attendants</h1>
        <a href="dashboard.php" class="btn">Back to Dashboard</a>
    </header>

    <main>
        <div class="container">
            <div class="card">
                <h2>Add New Attendant</h2>
                <form action="attendants.php" method="post">
                    <label for="name">Attendant Name:</label>
                    <input type="text" id="name" name="name" required>
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                    <label for="station_id">Gas Station:</label>
                    <select id="station_id" name="station_id" required>
                        <?php
                        if ($stations_result->num_rows > 0) {
                            while($row = $stations_result->fetch_assoc()) {
                                echo "<option value='" . $row["station_id"] . "'>" . $row["name"] . "</option>";
                            }
                        }
                        ?>
                    </select>
                    <button type="submit" class="btn">Add Attendant</button>
                </form>
            </div>
            <div class="card">
                <h2>All Attendants</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Station</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $row["attendant_id"] . "</td>";
                                echo "<td>" . $row["name"] . "</td>";
                                echo "<td>" . $row["station_name"] . "</td>";
                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='3'>No attendants found.</td></tr>";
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
