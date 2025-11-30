<?php
require_once 'lang.php';
?>
<!DOCTYPE html>
<html lang="<?php echo getLang(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('citizen_portal'); ?> | Fuel Subsidy</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <?php include 'language_switcher.php'; ?>
    <header>
        <h1><?php echo t('citizen_portal'); ?></h1>
    </header>

    <main>
        <div class="container">
            <div class="card">
                <h2><?php echo t('before_you_begin'); ?></h2>
                <p class="info-text">
                    <?php echo t('landing_info'); ?> <strong>300L</strong> <?php echo t('at_rm'); ?>
                </p>
                <ul style="padding-left: 1rem; margin: 0;">
                    <li><?php echo t('have_mykad'); ?></li>
                    <li><?php echo t('ensure_license'); ?></li>
                    <li><?php echo t('prepare_vehicle'); ?></li>
                </ul>
            </div>

            <div class="card">
                <h2><?php echo t('actions'); ?></h2>
                <a href="register.php" class="btn"><?php echo t('start_registration'); ?></a>
                <a href="login.php" class="btn"><?php echo t('existing_user_login'); ?></a>
            </div>
        </div>
    </main>

    <footer>
        <p><?php echo t('copyright'); ?></p>
    </footer>
</body>
</html>

