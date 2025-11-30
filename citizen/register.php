<?php
require_once 'lang.php';
$error_message = $_SESSION['registration_error'] ?? '';
unset($_SESSION['registration_error']);
?>
<!DOCTYPE html>
<html lang="<?php echo getLang(); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo t('citizen_registration'); ?></title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        #submitBtn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            background: #ccc !important;
        }
    </style>
</head>
<body>
    <?php include 'language_switcher.php'; ?>
    <header>
        <h1><?php echo t('citizen_registration'); ?></h1>
    </header>

    <main>
        <div class="container">
            <form action="register_process.php" method="post">
                <?php if (!empty($error_message)): ?>
                    <div class="alert alert-error"><?php echo $error_message; ?></div>
                <?php endif; ?>
                <h2><?php echo t('personal_details'); ?></h2>
                <p class="info-text"><?php echo t('registration_info'); ?></p>
                
                <label for="mykad"><?php echo t('mykad_number_12'); ?>:</label>
                <input type="text" id="mykad" name="mykad" pattern="[0-9]{12}" maxlength="12" required>

                <label for="name"><?php echo t('full_name'); ?>:</label>
                <input type="text" id="name" name="name" required>

                <label for="dob"><?php echo t('date_of_birth'); ?>:</label>
                <input type="date" id="dob" name="dob" required>

                <label for="phone"><?php echo t('phone_number'); ?>:</label>
                <input type="tel" id="phone" name="phone" pattern="[0-9+\-\s]+" required>

                <label for="email"><?php echo t('email_address'); ?>:</label>
                <input type="email" id="email" name="email" required>

                <label for="address"><?php echo t('residential_address'); ?>:</label>
                <textarea id="address" name="address" rows="3" required></textarea>

                <input type="hidden" name="license_number" value="AUTO-GENERATED">
                <input type="hidden" name="income_bracket" value="B40">
                <h2><?php echo t('driving_license_details'); ?></h2>
                <label for="license_expiry"><?php echo t('license_expiry_date'); ?>:</label>
                <input type="date" id="license_expiry" name="license_expiry" required>

                <label class="checkbox-field">
                    <input type="checkbox" id="malaysian_citizen" name="malaysian_citizen" required>
                    <?php echo t('confirm_malaysian'); ?>
                </label>

                <div style="margin: 1.5rem 0; padding: 1.5rem; border: 2px solid #00B0FF; border-radius: 12px; background: #f8fbff; text-align: center;">
                    <h3 style="margin: 0 0 1rem 0; color: #007ACC; font-size: 1rem; text-transform: uppercase;"><?php echo t('qr_verification_title'); ?></h3>
                    <p style="margin: 0 0 1rem 0; font-size: 0.9rem; color: #555;"><?php echo t('qr_verification_info'); ?></p>
                    <div style="display: flex; justify-content: center; margin: 1rem 0;">
                        <img src="qrverify.jpg" alt="MyDigitalID QR Code" style="max-width: 250px; width: 100%; height: auto; border: 2px solid #e0e0e0; border-radius: 8px; padding: 0.5rem; background: white;">
                    </div>
                    <button type="button" id="scanConfirmBtn" onclick="startVerification()" style="padding: 0.875rem 1.5rem; background: linear-gradient(135deg, #00B0FF 0%, #007ACC 100%); color: white; border: none; border-radius: 8px; font-weight: 600; text-transform: uppercase; font-size: 0.875rem; cursor: pointer; margin-top: 1rem;">
                        <?php echo t('i_have_scanned'); ?>
                    </button>
                    <div id="verificationStatus" style="margin-top: 1rem; font-size: 0.875rem; color: #007ACC; font-weight: 600; min-height: 1.5rem;"></div>
                </div>
                <input type="hidden" id="verificationComplete" name="verification_complete" value="0">

                <h2><?php echo t('vehicle_details'); ?></h2>
                <label for="vehicle_reg"><?php echo t('vehicle_registration'); ?>:</label>
                <input type="text" id="vehicle_reg" name="vehicle_reg" required>

                <label for="vehicle_type"><?php echo t('vehicle_type'); ?>:</label>
                <input type="text" id="vehicle_type" name="vehicle_type" required>

                <button type="submit" id="submitBtn" class="btn" disabled><?php echo t('register'); ?></button>
            </form>
        </div>
    </main>

    <footer>
        <p><?php echo t('copyright'); ?></p>
    </footer>

    <script>
        let countdownInterval;
        let secondsRemaining = 15;
        let verificationStarted = false;

        function startVerification() {
            if (verificationStarted) return;
            
            verificationStarted = true;
            document.getElementById('scanConfirmBtn').disabled = true;
            document.getElementById('scanConfirmBtn').style.opacity = '0.6';
            document.getElementById('scanConfirmBtn').style.cursor = 'not-allowed';
            document.getElementById('verificationComplete').value = '0';
            
            secondsRemaining = 15;
            const statusDiv = document.getElementById('verificationStatus');
            const submitBtn = document.getElementById('submitBtn');
            
            countdownInterval = setInterval(function() {
                statusDiv.innerHTML = '<?php echo t('verification_wait'); ?> <strong>' + secondsRemaining + '</strong> <?php echo t('verification_seconds'); ?>';
                secondsRemaining--;
                
                if (secondsRemaining < 0) {
                    clearInterval(countdownInterval);
                    statusDiv.innerHTML = '<span style="color: #00C853;"><?php echo t('verification_complete'); ?></span>';
                    document.getElementById('verificationComplete').value = '1';
                    submitBtn.disabled = false;
                    submitBtn.style.opacity = '1';
                    submitBtn.style.cursor = 'pointer';
                }
            }, 1000);
        }

        // Prevent form submission if verification not complete
        document.querySelector('form').addEventListener('submit', function(e) {
            if (document.getElementById('verificationComplete').value !== '1') {
                e.preventDefault();
                alert('<?php echo getLang() === 'bm' ? 'Sila lengkapkan pengesahan QR code terlebih dahulu.' : 'Please complete QR code verification first.'; ?>');
                return false;
            }
        });
    </script>
</body>
</html>
