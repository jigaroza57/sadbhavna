<?php
include 'connection.php';  // Include your database connection

if(isset($_POST['dept_name'])) {
    $dept_name = $_POST['dept_name'];
    // Query to get the doctor's name based on the selected department
    $query = "SELECT dr_name FROM department WHERE dept_name = '$dept_name' AND dlt = '0'";
    $result = mysqli_query($con, $query);

    if(mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        echo $row['dr_name'];  // Return the doctor's name as the response
    } else {
        echo "No doctor found";  // Handle case where no doctor is found
    }
} else {
    echo "Invalid request";  // Handle case where no department is selected
}
?>
