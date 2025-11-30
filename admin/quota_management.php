<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit();
}

include '../db.php';

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = "";
$error = "";

// Handle manual quota reset
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['reset_quota_citizen_id'])) {
    $citizen_id = $_POST['reset_quota_citizen_id'];
    $stmt = $conn->prepare("UPDATE citizens SET used_fuel_quota = 0, quota_reset_date = DATE_ADD(CURDATE(), INTERVAL 1 MONTH) WHERE id = ?");
    $stmt->bind_param("i", $citizen_id);

    if ($stmt->execute()) {
        $message = "Quota reset successfully for citizen ID: " . $citizen_id;
    } else {
        $error = "Failed to reset quota.";
    }
    $stmt->close();
}

// Handle default quota update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['default_quota'])) {
    $default_quota = (float)$_POST['default_quota'];
    $stmt = $conn->prepare("UPDATE citizens SET monthly_fuel_quota = ? WHERE income_bracket IN ('B40', 'M40')");
    $stmt->bind_param("d", $default_quota);
    if ($stmt->execute()) {
        $message = "Default quota updated to " . $default_quota . " liters for all eligible citizens.";
    } else {
        $error = "Failed to update default quota.";
    }
    $stmt->close();
}

// Fetch citizen quotas
$sql = "SELECT id, name, mykad_number, monthly_fuel_quota, used_fuel_quota, quota_reset_date FROM citizens ORDER BY quota_reset_date ASC";
$citizens = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quota Management</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <header>
        <h1>Quota Management</h1>
        <a href="dashboard.php" class="btn">Back to Dashboard</a>
    </header>

    <main>
        <div class="container">
            <div class="card">
                <h2>Default Quota Setting</h2>
                <?php if ($message): ?><div class="alert alert-success"><?= $message; ?></div><?php endif; ?>
                <?php if ($error): ?><div class="alert alert-error"><?= $error; ?></div><?php endif; ?>
                <form action="quota_management.php" method="post">
                    <label for="default_quota">Set Default Monthly Quota (L)</label>
                    <input type="number" name="default_quota" id="default_quota" value="300" step="10" min="100">
                    <button type="submit" class="btn">Update Default Quota</button>
                </form>
            </div>

            <div class="card">
                <h2>Citizen Quota Overview</h2>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>MyKad</th>
                            <th>Quota (L)</th>
                            <th>Used (L)</th>
                            <th>Remaining</th>
                            <th>Reset Date</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $citizens->fetch_assoc()): ?>
                            <tr>
                                <td><?= $row['id']; ?></td>
                                <td><?= $row['name']; ?></td>
                                <td><?= $row['mykad_number']; ?></td>
                                <td><?= number_format($row['monthly_fuel_quota'], 2); ?></td>
                                <td><?= number_format($row['used_fuel_quota'], 2); ?></td>
                                <td><?= number_format($row['monthly_fuel_quota'] - $row['used_fuel_quota'], 2); ?></td>
                                <td><?= date('d M Y', strtotime($row['quota_reset_date'])); ?></td>
                                <td>
                                    <form action="quota_management.php" method="post">
                                        <input type="hidden" name="reset_quota_citizen_id" value="<?= $row['id']; ?>">
                                        <button type="submit" class="btn">Reset Quota</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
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

