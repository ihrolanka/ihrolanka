<?php
// Smart cloud & local auto-setup script
include_once 'config/db.php';

echo "<h2>IHROL Database Setup</h2>";
echo "Connected to database: <strong>" . htmlspecialchars($dbname) . "</strong> on <strong>" . htmlspecialchars($servername) . "</strong><br><br>";

// 1. Create table with all required columns
$sql = "CREATE TABLE IF NOT EXISTS `members` (
  `id` int(6) unsigned NOT NULL AUTO_INCREMENT,
  `ref_no` varchar(50) DEFAULT NULL,
  `full_name` varchar(150) NOT NULL,
  `address` text DEFAULT NULL,
  `contact_no` varchar(20) DEFAULT NULL,
  `nic_no` varchar(20) DEFAULT NULL,
  `status` varchar(100) DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `introducer` varchar(100) DEFAULT NULL,
  `ic_issue_date` date DEFAULT NULL,
  `ic_exp_date` date DEFAULT NULL,
  `vip_pass` varchar(50) DEFAULT NULL,
  `driving_licence_no` varchar(50) DEFAULT NULL,
  `vehicle_no` varchar(50) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `ic_image` varchar(255) DEFAULT NULL,
  `id_card_back` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

if ($conn->query($sql) === TRUE) {
    echo "✓ Table 'members' created/verified successfully.<br>";
    // Ensure VIP pass driving licence & vehicle number columns exist on existing tables
    $colCheck1 = $conn->query("SHOW COLUMNS FROM `members` LIKE 'driving_licence_no'");
    if ($colCheck1 && $colCheck1->num_rows === 0) {
        $conn->query("ALTER TABLE `members` ADD COLUMN `driving_licence_no` varchar(50) DEFAULT NULL AFTER `vip_pass`");
        echo "✓ Added column 'driving_licence_no'.<br>";
    }
    $colCheck2 = $conn->query("SHOW COLUMNS FROM `members` LIKE 'vehicle_no'");
    if ($colCheck2 && $colCheck2->num_rows === 0) {
        $conn->query("ALTER TABLE `members` ADD COLUMN `vehicle_no` varchar(50) DEFAULT NULL AFTER `driving_licence_no`");
        echo "✓ Added column 'vehicle_no'.<br>";
    }
} else {
    die("Error creating table: " . $conn->error);
}

// 2. Check if table is empty, if empty insert all member records
$countRes = $conn->query("SELECT COUNT(*) as total FROM members");
$total = $countRes ? (int)$countRes->fetch_assoc()['total'] : 0;

if ($total === 0) {
    echo "Importing initial 44 members...<br>";
    if (file_exists('hro_db.sql')) {
        $lines = file('hro_db.sql');
        $inserted = false;
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if (strpos($trimmed, 'INSERT INTO `members`') === 0) {
                if ($conn->query($trimmed) === TRUE) {
                    echo "<strong style='color:green;'>✓ Successfully imported all 44 members from hro_db.sql!</strong><br>";
                    $inserted = true;
                } else {
                    echo "<span style='color:red;'>Error executing INSERT: " . $conn->error . "</span><br>";
                }
                break;
            }
        }
        if (!$inserted) {
            echo "Could not find INSERT statement in hro_db.sql.<br>";
        }
    }
} else {
    echo "Database already contains <strong>$total</strong> members.<br>";
}

echo "<br><strong style='color:#10b981;'>All Set! Your system is ready.</strong><br><br>";
echo "<a href='index.php' style='display:inline-block; padding:10px 20px; background:#f97316; color:#fff; text-decoration:none; border-radius:6px; font-weight:bold;'>Go to Official Homepage</a> &nbsp;";
echo "<a href='dashboard.php' style='display:inline-block; padding:10px 20px; background:#0284c7; color:#fff; text-decoration:none; border-radius:6px; font-weight:bold;'>Go to Admin Dashboard</a>";

$conn->close();
?>
