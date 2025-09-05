<?php
include 'connection.php';
$sno = $_POST['sno'];
$pname = $_POST['pname'];
$bill_no = $_POST['bill_no'];
$discharge_date = $_POST['discharge_date'];
$bed_charge = $_POST['bed_charge'];

$total_charge = 0; // Initialize the total charge variable

if (isset($_POST['name-group']) && is_array($_POST['name-group']) && isset($_POST['price-group']) && is_array($_POST['price-group'])) {
     $names = $_POST['name-group'];
     $prices = $_POST['price-group'];

     // Make sure the number of names and prices match
     if (count($names) === count($prices)) {
          foreach ($names as $key => $item) {
               $name = isset($item['name']) ? $item['name'] : '';
               $price = isset($_POST['price-group'][$key]['price']) ? $_POST['price-group'][$key]['price'] : '';

               // Sanitize input to prevent SQL injection
               $name = $con->real_escape_string($name);
               $price = $con->real_escape_string($price);



               // Convert price to float for sum calculation
               $price = floatval($price);

               // Add the price to the total charge
               $total_charge += $price;


               // Insert data into the bill table
               $sql = "INSERT INTO `bill`(`sno`, `name`,`bill_no`,`charge_name`,`charge_price` ,`discharge_date`) 
                     VALUES ('$sno','$pname','$bill_no','$name','$price','$discharge_date')";

               $result = mysqli_query($con, $sql);

               if (!$result) {
                    // Handle error if insertion fails
                    echo "Error: " . mysqli_error($con);
               }
          }

          // After the loop, add the case charge to the total charge
          $total_charge += floatval($bed_charge);

          // Now update the `total_charge` field for each row associated with this bill
          $sql_update = "UPDATE `bill` 
                       SET `total_charge` = '$total_charge' 
                       WHERE `sno` = '$sno' AND `bill_no` = '$bill_no'";

          $result_update = mysqli_query($con, $sql_update);

          if (!$result_update) {
               // Handle error if the update fails
               echo "Error updating total charge: " . mysqli_error($con);
          }
          // echo "Data inserted successfully!";
     } else {
          echo "Error: The number of names and prices do not match.";
     }
} else {
     echo "Error: No valid input received.";
}



if ($result) {
     echo '<script>
     window.location.href="print_bill.php?id=' . $sno . '&bill_no=' . $bill_no . '";
     </script>';
} else {
     echo '<script>
     window.location.href="view_admit.php";
     </script>';
}
