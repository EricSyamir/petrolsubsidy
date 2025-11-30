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

// Get citizen data
$sql = "SELECT * FROM citizens WHERE id = '$citizen_id'";
$result = $conn->query($sql);
$citizen = $result->fetch_assoc();

// Get vehicle data
$sql = "SELECT * FROM vehicles WHERE owner_id = '$citizen_id'";
$vehicles_result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="<?php echo getLang(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('citizen_dashboard'); ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include 'language_switcher.php'; ?>
    <header>
        <h1><?php echo t('welcome'); ?>, <?php echo $_SESSION['citizen_name']; ?></h1>
        <a href="logout.php" class="btn"><?php echo t('logout'); ?></a>
    </header>

    <main>
        <div class="container">
            <div class="card">
                <h2><?php echo t('ron95_subsidy_status'); ?></h2>
                <p><strong><?php echo t('eligibility'); ?>:</strong> <?php echo $citizen['eligibility_status'] ? t('eligible_for') : t('not_eligible'); ?></p>
                
                <?php if ($citizen['eligibility_status']): ?>
                <div class="quota-info">
                    <h3><?php echo t('monthly_fuel_quota'); ?></h3>
                    <?php 
                    $quotaUsed = $citizen['used_fuel_quota'];
                    $quotaTotal = $citizen['monthly_fuel_quota'];
                    $quotaRemaining = $quotaTotal - $quotaUsed;
                    $quotaPercentage = ($quotaUsed / $quotaTotal) * 100;
                    ?>
                    <p><?php echo t('used'); ?>: <?php echo number_format($quotaUsed, 2); ?>L / <?php echo number_format($quotaTotal, 2); ?>L</p>
                    <div class="quota-bar">
                        <div class="quota-fill" style="width: <?php echo $quotaPercentage; ?>%"></div>
                    </div>
                    <p><?php echo t('remaining'); ?>: <strong><?php echo number_format($quotaRemaining, 2); ?>L</strong></p>
                    <p><small><?php echo t('quota_resets_on'); ?>: <?php echo date('d M Y', strtotime($citizen['quota_reset_date'])); ?></small></p>
                </div>
                
                <div class="pricing-info">
                    <div class="price-card subsidized">
                        <h4><?php echo t('subsidized_rate'); ?></h4>
                        <p><strong>RM 1.99/L</strong></p>
                        <small><?php echo t('within_quota'); ?></small>
                    </div>
                    <div class="price-card market">
                        <h4><?php echo t('market_rate'); ?></h4>
                        <p><strong>RM 2.65/L</strong></p>
                        <small><?php echo t('after_quota_exceeded'); ?></small>
                    </div>
                </div>
                <?php endif; ?>
                
                <p><strong><?php echo t('license'); ?>:</strong> <?php echo $citizen['driving_license_number']; ?> (<?php echo t('expires'); ?>: <?php echo date('d M Y', strtotime($citizen['driving_license_expiry'])); ?>)</p>
            </div>

            <div class="card">
                <h2><?php echo t('registered_vehicles'); ?></h2>
                <?php
                if ($vehicles_result->num_rows > 0) {
                    while($row = $vehicles_result->fetch_assoc()) {
                        echo "<p>" . $row["registration_number"] . " (" . $row["type"] . ")</p>";
                    }
                } else {
                    echo "<p>" . t('no_vehicles') . "</p>";
                }
                ?>
            </div>

            <div class="card">
                <h2><?php echo t('actions'); ?></h2>
                <a href="transactions.php" class="btn"><?php echo t('view_transactions'); ?></a>
                <a href="qr_code.php" class="btn"><?php echo t('show_qr_code'); ?></a>
            </div>
        </div>
    </main>

    <footer>
        <p><?php echo t('copyright'); ?></p>
    </footer>
</body>
</html>
