<?php
include 'connection.php';

$sno = $_POST['sno'];
$pname = $_POST['pname'];
$bill_no = $_POST['bill_no'];
$discharge_date = $_POST['discharge_date'];
$case_charge = $_POST['case_charge'];

$total_charge = 0; // Initialize the total charge variable

// Handle editing existing charges
if (isset($_POST['id-group']) && is_array($_POST['id-group'])) {
    foreach ($_POST['id-group'] as $key => $item) {
        $id = isset($item['id']) ? $con->real_escape_string($item['id']) : ''; // Charge ID
        $name = isset($_POST['name-group'][$key]['name']) ? $con->real_escape_string($_POST['name-group'][$key]['name']) : ''; // Charge Name
        $price = isset($_POST['price-group'][$key]['price']) ? floatval($con->real_escape_string($_POST['price-group'][$key]['price'])) : 0; // Charge Price

        // Add the price to the total charge
        $total_charge += $price;

        // Update existing charge details into the opd_bill table using the charge ID
        $sql_update_existing = "UPDATE `opd_bill` 
                                SET `charge_name` = '$name', `charge_price` = '$price'
                                WHERE `id` = '$id'";

        $result_update_existing = mysqli_query($con, $sql_update_existing);

        if (!$result_update_existing) {
            // Handle error if the update fails
            echo "Error updating existing charge: " . mysqli_error($con);
        }
    }
}

// Handle adding new charges
if (isset($_POST['new_name-group']) && is_array($_POST['new_name-group']) && isset($_POST['new_price-group']) && is_array($_POST['new_price-group'])) {
    foreach ($_POST['new_name-group'] as $key => $new_name) {
        $new_price = isset($_POST['new_price-group'][$key]['new_price']) ? $_POST['new_price-group'][$key]['new_price'] : '';

        // Sanitize input to prevent SQL injection
        $new_name = $con->real_escape_string($new_name['new_name']);
        $new_price = $con->real_escape_string($new_price);

        // Convert price to float for sum calculation
        $new_price = floatval($new_price);

        // Add the price to the total charge
        $total_charge += $new_price;

        // Insert new charge details into the opd_bill table
        $sql_insert_new = "INSERT INTO `opd_bill`(`sno`, `name`, `bill_no`, `charge_name`, `charge_price`, `bill_date`) 
                           VALUES ('$sno','$pname','$bill_no','$new_name','$new_price','$discharge_date')";

        $result_insert_new = mysqli_query($con, $sql_insert_new);

        if (!$result_insert_new) {
            // Handle error if the insertion fails
            echo "Error inserting new charge: " . mysqli_error($con);
        }
    }
}


// After handling charges, add the case charge to the total charge
$total_charge += floatval($case_charge);

// Update the `total_charge` field for this bill
$sql_update_total = "UPDATE `opd_bill` 
                     SET `total_charge` = '$total_charge' , `bill_date` = '$discharge_date'
                     WHERE `sno` = '$sno' AND `bill_no` = '$bill_no'";

$result_update_total = mysqli_query($con, $sql_update_total);

if (!$result_update_total) {
    // Handle error if the update fails
    echo "Error updating total charge: " . mysqli_error($con);
}

// Redirect based on the result
if ($result_update_existing && $result_update_total) {
    echo '<script>
    window.location.href="print_opd_bill.php?id=' . $sno . '&bill_no=' . $bill_no . '";
    </script>';
} else {
    echo '<script>
    window.location.href="home.php";
    </script>';
}
