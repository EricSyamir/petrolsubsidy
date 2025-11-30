<?php
/**
 * One-stop initialization script for the Fuel Subsidy Management System.
 * Run once after cloning/deploying:
 *    php initialize_system.php
 */

$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "petrolsubsidy";

function logMessage($message) {
    echo $message . "<br>";
}

function executeStatement($conn, $sql, $label) {
    if ($conn->query($sql) === TRUE) {
        logMessage("✓ $label");
    } else {
        logMessage("✗ $label :: " . $conn->error);
    }
}

// 1. Connect to MySQL server (without specifying database) and create DB if needed
$serverConn = new mysqli($servername, $username, $password);
if ($serverConn->connect_error) {
    die("Connection failed: " . $serverConn->connect_error);
}

executeStatement($serverConn, "CREATE DATABASE IF NOT EXISTS `$dbname`", "Database ensured ($dbname)");
$serverConn->close();

// 2. Connect to the target database
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 3. Create / update core tables
$tableStatements = [
    "CREATE TABLE IF NOT EXISTS citizens (
        id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        mykad_number VARCHAR(12) NOT NULL UNIQUE,
        name VARCHAR(255) NOT NULL,
        dob DATE NOT NULL,
        phone_number VARCHAR(15),
        email VARCHAR(255),
        address TEXT,
        driving_license_number VARCHAR(20),
        driving_license_expiry DATE,
        monthly_fuel_quota DECIMAL(10,2) NOT NULL DEFAULT 300.00,
        used_fuel_quota DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        quota_reset_date DATE NOT NULL DEFAULT '1970-01-01',
        income_bracket ENUM('B40','M40','T20') DEFAULT 'B40',
        subsidy_balance DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        has_driving_license BOOLEAN NOT NULL DEFAULT 0,
        eligibility_status BOOLEAN NOT NULL DEFAULT 0,
        is_malaysian_citizen BOOLEAN NOT NULL DEFAULT 1,
        reg_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )",
    "CREATE TABLE IF NOT EXISTS vehicles (
        vehicle_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        owner_id INT UNSIGNED NOT NULL,
        registration_number VARCHAR(10) NOT NULL,
        type VARCHAR(50) NOT NULL,
        FOREIGN KEY (owner_id) REFERENCES citizens(id)
    )",
    "CREATE TABLE IF NOT EXISTS gas_stations (
        station_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        location VARCHAR(255) NOT NULL,
        name VARCHAR(255) NOT NULL
    )",
    "CREATE TABLE IF NOT EXISTS attendants (
        attendant_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        station_id INT UNSIGNED NOT NULL,
        password VARCHAR(255) NOT NULL,
        FOREIGN KEY (station_id) REFERENCES gas_stations(station_id)
    )",
    "CREATE TABLE IF NOT EXISTS transactions (
        transaction_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        citizen_id INT UNSIGNED NOT NULL,
        vehicle_id INT UNSIGNED NOT NULL,
        station_id INT UNSIGNED NOT NULL,
        fuel_type ENUM('RON95','RON97','DIESEL') NOT NULL DEFAULT 'RON95',
        liters_purchased DECIMAL(10,2) NOT NULL,
        price_per_liter DECIMAL(10,2) NOT NULL,
        subsidized_price DECIMAL(10,2) NOT NULL DEFAULT 1.99,
        market_price DECIMAL(10,2) NOT NULL DEFAULT 2.65,
        total_amount DECIMAL(10,2) NOT NULL,
        subsidy_applied DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        quota_used DECIMAL(10,2) NOT NULL DEFAULT 0.00,
        timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        eligibility_status BOOLEAN NOT NULL,
        fraud_flag BOOLEAN NOT NULL DEFAULT 0,
        FOREIGN KEY (citizen_id) REFERENCES citizens(id),
        FOREIGN KEY (vehicle_id) REFERENCES vehicles(vehicle_id),
        FOREIGN KEY (station_id) REFERENCES gas_stations(station_id)
    )",
    "CREATE TABLE IF NOT EXISTS subsidy_records (
        record_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        citizen_id INT UNSIGNED NOT NULL,
        transaction_id INT UNSIGNED NOT NULL,
        month_year VARCHAR(7) NOT NULL,
        litres_used DECIMAL(10,2) NOT NULL,
        quota_remaining DECIMAL(10,2) NOT NULL,
        subsidy_amount DECIMAL(10,2) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (citizen_id) REFERENCES citizens(id),
        FOREIGN KEY (transaction_id) REFERENCES transactions(transaction_id)
    )",
    "CREATE TABLE IF NOT EXISTS admins (
        admin_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(255) NOT NULL,
        permissions TEXT NOT NULL,
        password VARCHAR(255) NOT NULL
    )",
    "CREATE TABLE IF NOT EXISTS fraud_logs (
        log_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        citizen_id INT UNSIGNED NOT NULL,
        transaction_id INT UNSIGNED NOT NULL,
        rule_violated VARCHAR(255) NOT NULL,
        timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (citizen_id) REFERENCES citizens(id),
        FOREIGN KEY (transaction_id) REFERENCES transactions(transaction_id)
    )",
    "CREATE TABLE IF NOT EXISTS system_logs (
        log_id INT AUTO_INCREMENT PRIMARY KEY,
        log_type VARCHAR(50) NOT NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )"
];

foreach ($tableStatements as $statement) {
    executeStatement($conn, $statement, "Table ensured");
}

// 4. Ensure altered columns exist for citizens table (in case table already existed)
$citizenAlters = [
    "ADD COLUMN IF NOT EXISTS phone_number VARCHAR(15)",
    "ADD COLUMN IF NOT EXISTS email VARCHAR(255)",
    "ADD COLUMN IF NOT EXISTS address TEXT",
    "ADD COLUMN IF NOT EXISTS driving_license_number VARCHAR(20)",
    "ADD COLUMN IF NOT EXISTS driving_license_expiry DATE",
    "ADD COLUMN IF NOT EXISTS monthly_fuel_quota DECIMAL(10,2) NOT NULL DEFAULT 300.00",
    "ADD COLUMN IF NOT EXISTS used_fuel_quota DECIMAL(10,2) NOT NULL DEFAULT 0.00",
    "ADD COLUMN IF NOT EXISTS quota_reset_date DATE NOT NULL DEFAULT '1970-01-01'",
    "ADD COLUMN IF NOT EXISTS income_bracket ENUM('B40','M40','T20') DEFAULT 'B40'",
    "ADD COLUMN IF NOT EXISTS subsidy_balance DECIMAL(10,2) NOT NULL DEFAULT 0.00",
    "ADD COLUMN IF NOT EXISTS has_driving_license BOOLEAN NOT NULL DEFAULT 0",
    "ADD COLUMN IF NOT EXISTS eligibility_status BOOLEAN NOT NULL DEFAULT 0",
    "ADD COLUMN IF NOT EXISTS is_malaysian_citizen BOOLEAN NOT NULL DEFAULT 1"
];

foreach ($citizenAlters as $alter) {
    executeStatement($conn, "ALTER TABLE citizens $alter", "Citizens schema update ($alter)");
}

// Update placeholder reset dates
executeStatement(
    $conn,
    "UPDATE citizens SET quota_reset_date = DATE_ADD(LAST_DAY(CURDATE()), INTERVAL 1 DAY) WHERE quota_reset_date = '1970-01-01' OR quota_reset_date IS NULL",
    "Quota reset dates normalized"
);

// 5. Stored procedure + event for monthly quota reset
$procedureSql = <<<SQL
DROP PROCEDURE IF EXISTS ResetMonthlyQuotas;
CREATE PROCEDURE ResetMonthlyQuotas()
BEGIN
    UPDATE citizens
    SET used_fuel_quota = 0.00,
        quota_reset_date = DATE_ADD(LAST_DAY(CURDATE()), INTERVAL 1 DAY)
    WHERE eligibility_status = 1
      AND quota_reset_date <= CURDATE();

    INSERT INTO system_logs (log_type, message)
    VALUES ('QUOTA_RESET', CONCAT('Monthly quotas reset for ', ROW_COUNT(), ' citizens'));
END
SQL;

if ($conn->multi_query($procedureSql)) {
    logMessage("✓ Quota reset procedure created");
    while ($conn->more_results() && $conn->next_result()) { /* flush results */ }
} else {
    logMessage("✗ Procedure creation failed :: " . $conn->error);
}

executeStatement($conn, "SET GLOBAL event_scheduler = ON", "Event scheduler enabled");

$eventSql = "
CREATE EVENT IF NOT EXISTS monthly_quota_reset
ON SCHEDULE EVERY 1 MONTH
STARTS DATE_ADD(LAST_DAY(CURDATE()), INTERVAL 1 DAY)
DO
  CALL ResetMonthlyQuotas()
";
executeStatement($conn, $eventSql, "Monthly quota reset event ensured");

// 6. Seed mock data if database is empty
$citizenCountResult = $conn->query("SELECT COUNT(*) AS total FROM citizens");
$citizenTotal = $citizenCountResult ? (int)$citizenCountResult->fetch_assoc()['total'] : 0;

if ($citizenTotal === 0) {
    logMessage("Seeding mock data...");

    // Gas stations
    $stationData = [
        ['name' => 'PetroMax KLCC', 'location' => 'Kuala Lumpur City Centre'],
        ['name' => 'Sabah Fuel Hub', 'location' => 'Kota Kinabalu, Sabah'],
        ['name' => 'Penang Coastline Station', 'location' => 'George Town, Penang']
    ];
    $stationIds = [];
    $stmt = $conn->prepare("INSERT INTO gas_stations (name, location) VALUES (?, ?)");
    foreach ($stationData as $station) {
        $stmt->bind_param("ss", $station['name'], $station['location']);
        $stmt->execute();
        $stationIds[] = $stmt->insert_id;
    }
    $stmt->close();

    // Admin
    $adminStmt = $conn->prepare("INSERT INTO admins (name, permissions, password) VALUES (?, ?, ?)");
    $adminName = "National Subsidy Officer";
    $adminPermissions = "ALL";
    $adminPassword = password_hash("Admin@123", PASSWORD_BCRYPT);
    $adminStmt->bind_param("sss", $adminName, $adminPermissions, $adminPassword);
    $adminStmt->execute();
    $adminStmt->close();

    // Attendants
    $attendantStmt = $conn->prepare("INSERT INTO attendants (name, station_id, password) VALUES (?, ?, ?)");
    $attendants = [
        ['name' => 'Farah Yusof', 'station_id' => $stationIds[0], 'password' => 'Attendant@123'],
        ['name' => 'Daniel Tan', 'station_id' => $stationIds[1], 'password' => 'Attendant@123']
    ];
    foreach ($attendants as $attendant) {
        $hash = password_hash($attendant['password'], PASSWORD_BCRYPT);
        $attendantStmt->bind_param("sis", $attendant['name'], $attendant['station_id'], $hash);
        $attendantStmt->execute();
    }
    $attendantStmt->close();

    // Citizens & Vehicles
    $citizens = [
        [
            'mykad' => '910101145678',
            'name' => 'Aishah Rahman',
            'dob' => '1991-01-01',
            'phone' => '012-3456789',
            'email' => 'aishah.rahman@example.com',
            'address' => 'No. 12, Jalan Ampang, Kuala Lumpur',
            'license' => 'D12345678',
            'license_expiry' => date('Y-m-d', strtotime('+2 years')),
            'income' => 'B40',
            'subsidy_balance' => 150.00
        ],
        [
            'mykad' => '850707086543',
            'name' => 'Lim Wei Sheng',
            'dob' => '1985-07-07',
            'phone' => '016-9988776',
            'email' => 'lim.weisheng@example.com',
            'address' => '25 Lorong Bukit Jambul, Penang',
            'license' => 'D99887766',
            'license_expiry' => date('Y-m-d', strtotime('+1 year')),
            'income' => 'M40',
            'subsidy_balance' => 80.00
        ],
        [
            'mykad' => '780212025432',
            'name' => 'Nor Azlan Musa',
            'dob' => '1978-02-12',
            'phone' => '013-4455667',
            'email' => 'nor.azlan@example.com',
            'address' => '18 Jalan Bunga Raya, Melaka',
            'license' => 'D44556677',
            'license_expiry' => date('Y-m-d', strtotime('+3 years')),
            'income' => 'B40',
            'subsidy_balance' => 200.00
        ]
    ];

    $nextResetDate = date('Y-m-01', strtotime('first day of next month'));

    $citizenStmt = $conn->prepare("INSERT INTO citizens (mykad_number, name, dob, phone_number, email, address, driving_license_number, driving_license_expiry, monthly_fuel_quota, used_fuel_quota, quota_reset_date, income_bracket, subsidy_balance, has_driving_license, eligibility_status, is_malaysian_citizen) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 300.00, ?, ?, ?, ?, 1, 1, 1)");
    $citizenParamTypes = str_repeat('s', 8) . 'dssd';

    $vehicleStmt = $conn->prepare("INSERT INTO vehicles (owner_id, registration_number, type) VALUES (?, ?, ?)");

    $transactionStmt = $conn->prepare("INSERT INTO transactions (citizen_id, vehicle_id, station_id, fuel_type, liters_purchased, price_per_liter, subsidized_price, market_price, total_amount, subsidy_applied, quota_used, eligibility_status, fraud_flag) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 1, 0)");

    $subsidyRecordStmt = $conn->prepare("INSERT INTO subsidy_records (citizen_id, transaction_id, month_year, litres_used, quota_remaining, subsidy_amount) VALUES (?, ?, ?, ?, ?, ?)");

    $citizenIds = [];
    $vehicleIds = [];

    foreach ($citizens as $index => $citizen) {
        $usedQuota = 90 + ($index * 30); // 90, 120, 150
        $citizenStmt->bind_param(
            $citizenParamTypes,
            $citizen['mykad'],
            $citizen['name'],
            $citizen['dob'],
            $citizen['phone'],
            $citizen['email'],
            $citizen['address'],
            $citizen['license'],
            $citizen['license_expiry'],
            $usedQuota,
            $nextResetDate,
            $citizen['income'],
            $citizen['subsidy_balance']
        );
        $citizenStmt->execute();
        $citizenId = $citizenStmt->insert_id;
        $citizenIds[] = $citizenId;

        // Vehicle per citizen
        $registration = 'MYS' . ($index + 1) . '234';
        $type = $index === 1 ? 'SUV' : 'Sedan';
        $vehicleStmt->bind_param("iss", $citizenId, $registration, $type);
        $vehicleStmt->execute();
        $vehicleIds[$citizenId] = $vehicleStmt->insert_id;

        // Transactions (3 per citizen)
        $transactions = [
            ['liters' => 30, 'station' => $stationIds[0]],
            ['liters' => 25, 'station' => $stationIds[1]],
            ['liters' => 35, 'station' => $stationIds[2]]
        ];

        $quotaUsed = 0;
        foreach ($transactions as $tx) {
            $liters = $tx['liters'];
            $stationId = $tx['station'];
            $pricePerLiter = 1.99;
            $subsidizedPrice = 1.99;
            $marketPrice = 2.65;
            $totalAmount = $liters * $pricePerLiter;
            $subsidyApplied = $liters * ($marketPrice - $subsidizedPrice);
            $quotaUsed += $liters;

            $fuelType = 'RON95';
            $transactionStmt->bind_param(
                "iiisddddddd",
                $citizenId,
                $vehicleIds[$citizenId],
                $stationId,
                $fuelType,
                $liters,
                $pricePerLiter,
                $subsidizedPrice,
                $marketPrice,
                $totalAmount,
                $subsidyApplied,
                $liters
            );
            $transactionStmt->execute();
            $transactionId = $transactionStmt->insert_id;

            $monthYear = date('Y-m');
            $quotaRemaining = 300 - $quotaUsed;
            $subsidyRecordStmt->bind_param("iisddd", $citizenId, $transactionId, $monthYear, $liters, $quotaRemaining, $subsidyApplied);
            $subsidyRecordStmt->execute();
        }
    }

    $citizenStmt->close();
    $vehicleStmt->close();
    $transactionStmt->close();
    $subsidyRecordStmt->close();

    logMessage("Mock data seeding complete.");
} else {
    logMessage("Existing data detected. Skipping mock data seeding.");
}

logMessage("<strong>Initialization complete. You can now use the system.</strong>");

$conn->close();
?>

