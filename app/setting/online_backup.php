<?php
include('../../connection.php');
date_default_timezone_set("Asia/Kabul");

// Backup directory (make sure this folder exists and is writable)
$backupDir = "../../assets/backup";

// Create directory if not exists
if (!is_dir($backupDir)) {
    mkdir($backupDir, 0777, true);
}

$path = $customer_name . "_" . date("Y-m-d_H-i-s") . ".sql";
$filename = $backupDir . "/" . $path;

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

if (file_exists($filename) && filesize($filename) > 0) {
    echo "✅ Waiting...";
    echo "<script>window.location.href='https://backup.rayansoft.com';</script>";
} else {
    echo "❌ Backup failed to save!";
}