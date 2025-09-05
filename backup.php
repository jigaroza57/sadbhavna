<?php
include "connection.php";
$database_name = 'sadbhav'; // change this to match your actual database name
error_reporting(0);
ini_set('display_errors', 0);

// Get all table names from the database
$tables = array("add_patient","admit_patient","bill","department","discharge_summary","opd_bill","registration");

// Initialize an empty SQL script
$sqlScript = "";

// Fetch table names from the database
$sql = "SHOW TABLES";
$result = mysqli_query($con, $sql);

// Check for errors in fetching table names
if (!$result) {
    die("Error fetching table names: " . mysqli_error($con));
}

// Fetch table names and add them to the $tables array
while ($row = mysqli_fetch_row($result)) {
    $tables[] = $row[0];
}

$sqlScript = "SET NAMES utf8mb4;\nSET foreign_key_checks = 0;\n";

foreach ($tables as $table) {
    // Drop table if exists
    $sqlScript .= "\nDROP TABLE IF EXISTS `$table`;\n";

    // Create table
    $query = "SHOW CREATE TABLE `$table`";
    $result = mysqli_query($con, $query);
    $row = mysqli_fetch_row($result);
    $sqlScript .= $row[1] . ";\n\n";

    // Dump data
    $query = "SELECT * FROM `$table`";
    $result = mysqli_query($con, $query);

    while ($row = mysqli_fetch_assoc($result)) {
        $row = array_map(function($value) {
            return isset($value) ? "'" . addslashes($value) . "'" : "NULL";
        }, $row);
        $sqlScript .= "INSERT INTO `$table` VALUES (" . implode(", ", $row) . ");\n";
    }
}

$sqlScript .= "\nSET foreign_key_checks = 1;\n";

// Close the MySQL connection
mysqli_close($con);

// If the SQL script is not empty
if (!empty($sqlScript)) {
    // Generate backup file name with timestamp
    $backup_file_name = $database_name . 'sadbhavbackup_' . date('Y-m-d') . '.sql';

    // Save the SQL script to a backup file
    file_put_contents($backup_file_name, $sqlScript);

    // Download the SQL backup file to the browser
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($backup_file_name) . '"');
    readfile($backup_file_name);

    // Delete the backup file after download
    unlink($backup_file_name);
    exit;
}
?>
