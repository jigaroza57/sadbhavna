<?php
session_start();
include "connection.php"; // Include your database connection file

if (isset($_POST['dept_name']) && !empty($_POST['dept_name'])) {
    $dept_name = ucfirst(strtolower($_POST['dept_name'])); // Capitalize the first letter

    // Assign department prefixes
    $prefix = '';
    switch ($dept_name) {
        case 'Medicine':
            $prefix = 'M-';
            break;
        case 'Gaynec': // Corrected spelling from 'Gaynec'
            $prefix = 'G-';
            break;
        case 'Orthopedic':
            $prefix = 'O-';
            break;
        case 'Surgery':
            $prefix = 'S-';
            break;
        case 'Ent':
            $prefix = 'E-';
            break;
        case 'Pediatric':
            $prefix = 'P-';
            break;
        case 'Dental':
            $prefix = 'D-';
            break;
        case 'Psychiatric':
            $prefix = 'SYC-';
            break;
        case 'General':
            $prefix = 'GNR-';
            break;
        default:
            echo "Invalid department name.";
            exit;
    }

    // Query to get the latest sno for the selected department
    $query = "SELECT `sno` FROM `add_patient` WHERE `dept_name` = '$dept_name' AND `dlt` = '0' ORDER BY `id` DESC LIMIT 1";
    $result = mysqli_query($con, $query) or die(mysqli_error($con));

    if (mysqli_num_rows($result) == 0) {
        // No entry in the selected department, start with the first number
        $number = $prefix . '1';
    } else {
        // Fetch the last sno and increment the numeric part
        $row = mysqli_fetch_array($result);
        $last_sno = $row['sno'];

        // Remove the prefix to get the numeric part
        $last_number = str_replace($prefix, '', $last_sno);

        // Increment the number and format the new ID
        $new_number = intval($last_number) + 1;
        $number = $prefix . $new_number;
    }

    // Display the generated number
    echo $number; // Send the generated ID back to the AJAX call
    exit; // Stop further execution
} else {
    echo "Please select a department.";
    exit;
}
?>
