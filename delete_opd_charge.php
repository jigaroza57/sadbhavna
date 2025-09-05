<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id']; // ID of the charge to delete
    $sno = $_POST['sno']; // Required to calculate total charge
    $bill_no = $_POST['bill_no']; // Required to calculate total charge

    // Step 1: Fetch the charge price before deletion
    $sql_fetch_price = "SELECT charge_price FROM opd_bill WHERE id = '$id'";
    $result_fetch = mysqli_query($con, $sql_fetch_price);
    $row = mysqli_fetch_assoc($result_fetch);
    $charge_price = floatval($row['charge_price']); // Get the charge price to deduct from total

    // Step 2: Delete the charge from the opd_bill table
    $sql_delete = "DELETE FROM opd_bill WHERE id = '$id'";
    if (mysqli_query($con, $sql_delete)) {
        // Step 3: Update total_charge after deletion
        $sql_update_total = "UPDATE opd_bill SET total_charge = total_charge - '$charge_price' WHERE sno = '$sno' AND bill_no = '$bill_no'";
        mysqli_query($con, $sql_update_total);
        echo "Charge deleted successfully.";
    } else {
        echo "Error deleting charge: " . mysqli_error($con);
    }
}
?>
