<?php
session_start();
if (!isset($_SESSION['citizen_id'])) {
    header("Location: login.php");
    exit();
}

require_once 'lang.php';

$citizen_id = $_SESSION['citizen_id'];
$qr_data = "citizen_id:" . $citizen_id;
$qr_code_url = "https://chart.googleapis.com/chart?chs=300x300&cht=qr&chl=" . urlencode($qr_data);
?>

<!DOCTYPE html>
<html lang="<?php echo getLang(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('your_qr_code'); ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include 'language_switcher.php'; ?>
    <header>
        <h1><?php echo t('your_qr_code'); ?></h1>
        <a href="dashboard.php" class="btn"><?php echo t('back_to_dashboard'); ?></a>
    </header>

    <main>
        <div class="container" style="text-align: center;">
            <p><?php echo t('qr_info'); ?></p>
            <img src="qr-code.png" alt="QR Code">
        </div>
    </main>

    <footer>
        <p><?php echo t('copyright'); ?></p>
    </footer>
</body>
</html>
