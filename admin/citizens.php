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

// Handle form submission for updating citizen
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['citizen_id'])) {
    $citizen_id = $_POST['citizen_id'];
    $monthly_quota = isset($_POST['monthly_quota']) ? (float)$_POST['monthly_quota'] : 300.0;
    $used_quota = isset($_POST['used_quota']) ? (float)$_POST['used_quota'] : 0.0;
    $income_bracket = $_POST['income_bracket'] ?? 'B40';

    // Update citizen record and recalculate eligibility
    $stmt = $conn->prepare(
        "UPDATE citizens 
         SET monthly_fuel_quota = ?, 
             used_fuel_quota = ?,
             income_bracket = ?,
             eligibility_status = CASE 
                 WHEN TIMESTAMPDIFF(YEAR, dob, CURDATE()) >= 18 
                      AND has_driving_license = 1 
                      AND driving_license_expiry > CURDATE()
                      AND is_malaysian_citizen = 1
                      AND ? IN ('B40', 'M40')
                 THEN 1 
                 ELSE 0 
             END 
         WHERE id = ?"
    );
    $stmt->bind_param("ddssi", $monthly_quota, $used_quota, $income_bracket, $income_bracket, $citizen_id);
    $stmt->execute();
    $stmt->close();
}

// Handle search
$search_term = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
    $search_term = $_POST['search'];
    $sql = "SELECT * FROM citizens WHERE mykad_number LIKE '%$search_term%' OR name LIKE '%$search_term%'";
} else {
    // Get all citizens
    $sql = "SELECT * FROM citizens";
}
$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Citizens</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Manage Citizens</h1>
        <a href="dashboard.php" class="btn">Back to Dashboard</a>
    </header>

    <main>
        <div class="container">
            <div class="card">
                <form action="citizens.php" method="post">
                    <input type="text" name="search" placeholder="Search by MyKad or Name" value="<?php echo $search_term; ?>">
                    <button type="submit" class="btn">Search</button>
                </form>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>MyKad</th>
                        <th>Name</th>
                        <th>DOB</th>
                        <th>License</th>
                        <th>Income</th>
                        <th>Monthly Quota</th>
                        <th>Used Quota</th>
                        <th>Eligibility</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    if ($result->num_rows > 0) {
                        while($row = $result->fetch_assoc()) {
                            $license_status = (strtotime($row["driving_license_expiry"]) > time()) ? 'Valid' : 'Expired';
                            $quota_percentage = ($row["used_fuel_quota"] / $row["monthly_fuel_quota"]) * 100;
                            
                            echo "<tr>";
                            echo "<form action='citizens.php' method='post'>";
                            echo "<td>" . $row["id"] . "<input type='hidden' name='citizen_id' value='" . $row["id"] . "'></td>";
                            echo "<td>" . $row["mykad_number"] . "</td>";
                            echo "<td>" . $row["name"] . "</td>";
                            echo "<td>" . $row["dob"] . "</td>";
                            echo "<td>" . $row["driving_license_number"] . "<br><small>(" . $license_status . ")</small></td>";
                            echo "<td>";
                            echo "<select name='income_bracket'>";
                            echo "<option value='B40'" . ($row["income_bracket"] == 'B40' ? ' selected' : '') . ">B40</option>";
                            echo "<option value='M40'" . ($row["income_bracket"] == 'M40' ? ' selected' : '') . ">M40</option>";
                            echo "<option value='T20'" . ($row["income_bracket"] == 'T20' ? ' selected' : '') . ">T20</option>";
                            echo "</select>";
                            echo "</td>";
                            echo "<td><input type='number' name='monthly_quota' value='" . $row["monthly_fuel_quota"] . "' step='0.01'></td>";
                            echo "<td>";
                            echo "<input type='number' name='used_quota' value='" . $row["used_fuel_quota"] . "' step='0.01'>";
                            echo "<br><small>" . number_format($quota_percentage, 1) . "% used</small>";
                            echo "</td>";
                            echo "<td>" . ($row["eligibility_status"] ? '<span style="color:green">Eligible</span>' : '<span style="color:red">Not Eligible</span>') . "</td>";
                            echo "<td><button type='submit' class='btn'>Update</button></td>";
                            echo "</form>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='10'>No citizens found.</td></tr>";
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
