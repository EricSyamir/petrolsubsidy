<?php
require_once 'lang.php';
$registration_notice = $_SESSION['registration_notice'] ?? '';
unset($_SESSION['registration_notice']);
?>
<!DOCTYPE html>
<html lang="<?php echo getLang(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('citizen_login'); ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include 'language_switcher.php'; ?>
    <header>
        <h1><?php echo t('citizen_login'); ?></h1>
    </header>

    <main>
        <div class="container">
            <form action="login_process.php" method="post">
                <?php if (!empty($registration_notice)): ?>
                    <div class="alert alert-success"><?php echo $registration_notice; ?></div>
                <?php endif; ?>
                <label for="mykad"><?php echo t('mykad_number'); ?>:</label>
                <input type="text" id="mykad" name="mykad" required>

                <button type="submit" class="btn"><?php echo t('login'); ?></button>
            </form>
        </div>
    </main>

    <footer>
        <p><?php echo t('copyright'); ?></p>
    </footer>
</body>
</html>
