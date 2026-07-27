<?php
include('../../connection.php');
date_default_timezone_set("Asia/Kabul");

// Method 1: Try Windows Downloads directory first
if (strtoupper(substr(PHP_OS, 0, 3)) === 'WIN') {
    $downloadsDir = getenv('USERPROFILE') . '/Downloads';
} else {
    // For Linux/Mac
    $downloadsDir = getenv('HOME') . '/Downloads';
}

// Method 2: Fallback if above doesn't work
if (!is_dir($downloadsDir)) {
    $downloadsDir = getenv('HOMEDRIVE') . getenv('HOMEPATH') . '/Downloads';
}

// Final fallback to current directory
if (!is_dir($downloadsDir)) {
    $downloadsDir = './';
}

$backupDir = $downloadsDir . "/database_backups";

// Create directory if not exists
if (!is_dir($backupDir)) {
    if (!mkdir($backupDir, 0777, true)) {
        die("❌ Failed to create backup directory: " . htmlspecialchars($backupDir));
    }
}

$path = $customer_name . "_" . date("Y-m-d_H-i-s") . ".sql";
$filename = $backupDir . "/" . $path;

// Rest of your code remains the same...
// Open file for writing
$file = fopen($filename, "w");

fwrite($file, "-- Backup Data Only from `$db`\n");
fwrite($file, "-- Date: " . date("Y-m-d H:i:s") . "\n\n");

// Fetch all tables
$tables = [];
$result = $con->query("SELECT table_name FROM information_schema.tables WHERE table_schema = DATABASE() AND table_type = 'BASE TABLE'");
while ($row = $result->fetch_array()) {
    $tables[] = $row[0];
}

// Generate only INSERTs
foreach ($tables as $table) {
    $result = $con->query("SELECT * FROM $table");
    $columnCount = $result->field_count;

    while ($row = $result->fetch_row()) {
        $line = "INSERT INTO `$table` VALUES(";
        for ($j = 0; $j < $columnCount; $j++) {
            $row[$j] = addslashes($row[$j]);
            $row[$j] = str_replace("\n", "\\n", $row[$j]);
            $line .= isset($row[$j]) ? '"' . $row[$j] . '"' : 'NULL';
            if ($j < ($columnCount - 1)) {
                $line .= ',';
            }
        }
        $line .= ");\n";
        fwrite($file, $line);
    }
    fwrite($file, "\n");
}

fclose($file);

echo "<button class='btn btn-success' onclick='history.back();'>بازگشت</button><hr>";
if (file_exists($filename) && filesize($filename) > 0) {
     echo "✅ Backup saved successfully!<br>";
     echo "📁 Location: " . htmlspecialchars($filename) . "<br>";
     echo "📊 Size: " . filesize($filename) . " bytes";
} else {
    echo "❌ Backup failed to save! Check directory permissions.";
}
?>