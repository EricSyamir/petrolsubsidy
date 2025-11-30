<?php

// Suppress warning if session is already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Handle language switching
if (isset($_GET['lang']) && in_array($_GET['lang'], ['en', 'bm'])) {
    $_SESSION['lang'] = $_GET['lang'];
    if (isset($_GET['redirect'])) {
        header("Location: " . $_GET['redirect']);
    } else {
        header("Location: landing.php");
    }
    exit();
}

// Set default language
if (!isset($_SESSION['lang'])) {
    $_SESSION['lang'] = 'en'; // Default to English
}

$lang = $_SESSION['lang'];

// Translation arrays
$translations = [
    'en' => [
        // Common
        'welcome' => 'Welcome',
        'logout' => 'Logout',
        'login' => 'Login',
        'register' => 'Register',
        'language' => 'Language',
        'english' => 'English',
        'bahasa_malaysia' => 'Bahasa Malaysia',
        
        // Landing Page
        'citizen_portal' => 'Citizen Portal',
        'before_you_begin' => 'Before You Begin',
        'landing_info' => 'RON95 subsidy access is reserved for Malaysian citizens aged 18+ with valid driving licenses. Monthly quota:',
        'at_rm' => 'at RM1.99/L. Purchases beyond quota follow market price.',
        'have_mykad' => 'Have your MyKad ready',
        'ensure_license' => 'Ensure your license hasn\'t expired',
        'prepare_vehicle' => 'Prepare basic vehicle information',
        'actions' => 'Actions',
        'start_registration' => 'Start Registration',
        'existing_user_login' => 'Existing User Login',
        
        // Login
        'citizen_login' => 'Citizen Login',
        'mykad_number' => 'MyKad Number',
        
        // Registration
        'citizen_registration' => 'Citizen Registration',
        'personal_details' => 'Personal Details',
        'registration_info' => 'RON95 subsidies (RM1.99/L) are granted to Malaysian citizens aged 18+ with valid driving licenses. Monthly quota: 300 liters.',
        'mykad_number_12' => 'MyKad Number (12 digits)',
        'full_name' => 'Full Name (as per MyKad)',
        'date_of_birth' => 'Date of Birth',
        'phone_number' => 'Phone Number',
        'email_address' => 'Email Address',
        'residential_address' => 'Residential Address',
        'driving_license_details' => 'Driving License Details',
        'license_expiry_date' => 'License Expiry Date',
        'confirm_malaysian' => 'I confirm that I am a Malaysian citizen.',
        'qr_verification_title' => 'MyDigitalID Verification',
        'qr_verification_info' => 'Please scan the QR code below using the MyDigitalID app to verify your Malaysian citizenship.',
        'i_have_scanned' => 'I Have Scanned',
        'verification_wait' => 'Please wait',
        'verification_seconds' => 'seconds before proceeding...',
        'verification_complete' => 'Verification complete! You can now proceed.',
        'vehicle_details' => 'Vehicle Details',
        'vehicle_registration' => 'Vehicle Registration Number',
        'vehicle_type' => 'Vehicle Type',
        
        // Dashboard
        'citizen_dashboard' => 'Citizen Dashboard',
        'ron95_subsidy_status' => 'RON95 Subsidy Status',
        'eligibility' => 'Eligibility',
        'eligible_for' => 'Eligible for RM1.99/L',
        'not_eligible' => 'Not Eligible (Market Rate RM2.65/L)',
        'monthly_fuel_quota' => 'Monthly Fuel Quota',
        'used' => 'Used',
        'remaining' => 'Remaining',
        'quota_resets_on' => 'Quota resets on',
        'subsidized_rate' => 'Subsidized Rate',
        'within_quota' => 'Within quota',
        'market_rate' => 'Market Rate',
        'after_quota_exceeded' => 'After quota exceeded',
        'license' => 'License',
        'expires' => 'Expires',
        'registered_vehicles' => 'Registered Vehicles',
        'no_vehicles' => 'No vehicles registered.',
        'view_transactions' => 'View Transactions',
        'show_qr_code' => 'Show QR Code',
        
        // Transactions
        'transaction_history' => 'Transaction History',
        'back_to_dashboard' => 'Back to Dashboard',
        'transaction_id' => 'Transaction ID',
        'station' => 'Station',
        'liters' => 'Liters',
        'total_amount' => 'Total Amount',
        'subsidy_applied' => 'Subsidy Applied',
        'date' => 'Date',
        'no_transactions' => 'No transactions found.',
        
        // QR Code
        'your_qr_code' => 'Your QR Code',
        'qr_info' => 'Show this QR code to the gas station attendant to process your fuel subsidy.',
        
        // Footer
        'copyright' => '© 2025 Fuel Subsidy Management System'
    ],
    'bm' => [
        // Common
        'welcome' => 'Selamat Datang',
        'logout' => 'Log Keluar',
        'login' => 'Log Masuk',
        'register' => 'Daftar',
        'language' => 'Bahasa',
        'english' => 'English',
        'bahasa_malaysia' => 'Bahasa Malaysia',
        
        // Landing Page
        'citizen_portal' => 'Portal Warganegara',
        'before_you_begin' => 'Sebelum Anda Mula',
        'landing_info' => 'Akses subsidi RON95 dikhaskan untuk warganegara Malaysia berumur 18+ dengan lesen memandu yang sah. Kuota bulanan:',
        'at_rm' => 'pada RM1.99/L. Pembelian melebihi kuota mengikut harga pasaran.',
        'have_mykad' => 'Sediakan MyKad anda',
        'ensure_license' => 'Pastikan lesen anda belum tamat tempoh',
        'prepare_vehicle' => 'Sediakan maklumat kenderaan asas',
        'actions' => 'Tindakan',
        'start_registration' => 'Mula Pendaftaran',
        'existing_user_login' => 'Log Masuk Pengguna Sedia Ada',
        
        // Login
        'citizen_login' => 'Log Masuk Warganegara',
        'mykad_number' => 'Nombor MyKad',
        
        // Registration
        'citizen_registration' => 'Pendaftaran Warganegara',
        'personal_details' => 'Butiran Peribadi',
        'registration_info' => 'Subsidi RON95 (RM1.99/L) diberikan kepada warganegara Malaysia berumur 18+ dengan lesen memandu yang sah. Kuota bulanan: 300 liter.',
        'mykad_number_12' => 'Nombor MyKad (12 digit)',
        'full_name' => 'Nama Penuh (seperti dalam MyKad)',
        'date_of_birth' => 'Tarikh Lahir',
        'phone_number' => 'Nombor Telefon',
        'email_address' => 'Alamat E-mel',
        'residential_address' => 'Alamat Tempat Tinggal',
        'driving_license_details' => 'Butiran Lesen Memandu',
        'license_expiry_date' => 'Tarikh Tamat Lesen',
        'confirm_malaysian' => 'Saya mengesahkan bahawa saya adalah warganegara Malaysia.',
        'qr_verification_title' => 'Pengesahan MyDigitalID',
        'qr_verification_info' => 'Sila imbas kod QR di bawah menggunakan aplikasi MyDigitalID untuk mengesahkan kewarganegaraan Malaysia anda.',
        'i_have_scanned' => 'Saya Sudah Imbas',
        'verification_wait' => 'Sila tunggu',
        'verification_seconds' => 'saat sebelum meneruskan...',
        'verification_complete' => 'Pengesahan selesai! Anda kini boleh meneruskan.',
        'vehicle_details' => 'Butiran Kenderaan',
        'vehicle_registration' => 'Nombor Pendaftaran Kenderaan',
        'vehicle_type' => 'Jenis Kenderaan',
        
        // Dashboard
        'citizen_dashboard' => 'Papan Pemuka Warganegara',
        'ron95_subsidy_status' => 'Status Subsidi RON95',
        'eligibility' => 'Kelayakan',
        'eligible_for' => 'Layak untuk RM1.99/L',
        'not_eligible' => 'Tidak Layak (Harga Pasaran RM2.65/L)',
        'monthly_fuel_quota' => 'Kuota Bahan Api Bulanan',
        'used' => 'Digunakan',
        'remaining' => 'Baki',
        'quota_resets_on' => 'Kuota ditetapkan semula pada',
        'subsidized_rate' => 'Kadar Subsidi',
        'within_quota' => 'Dalam kuota',
        'market_rate' => 'Kadar Pasaran',
        'after_quota_exceeded' => 'Selepas kuota melebihi',
        'license' => 'Lesen',
        'expires' => 'Tamat tempoh',
        'registered_vehicles' => 'Kenderaan Berdaftar',
        'no_vehicles' => 'Tiada kenderaan berdaftar.',
        'view_transactions' => 'Lihat Transaksi',
        'show_qr_code' => 'Tunjukkan Kod QR',
        
        // Transactions
        'transaction_history' => 'Sejarah Transaksi',
        'back_to_dashboard' => 'Kembali ke Papan Pemuka',
        'transaction_id' => 'ID Transaksi',
        'station' => 'Stesen',
        'liters' => 'Liter',
        'total_amount' => 'Jumlah Keseluruhan',
        'subsidy_applied' => 'Subsidi Digunakan',
        'date' => 'Tarikh',
        'no_transactions' => 'Tiada transaksi dijumpai.',
        
        // QR Code
        'your_qr_code' => 'Kod QR Anda',
        'qr_info' => 'Tunjukkan kod QR ini kepada pekerja stesen minyak untuk memproses subsidi bahan api anda.',
        
        // Footer
        'copyright' => '© 2025 Sistem Pengurusan Subsidi Bahan Api'
    ]
];

// Helper function to get translation
function t($key) {
    global $translations, $lang;
    return $translations[$lang][$key] ?? $translations['en'][$key] ?? $key;
}

// Helper function to get current language
function getLang() {
    global $lang;
    return $lang;
}
?>

