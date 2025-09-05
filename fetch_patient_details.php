<?php
include 'connection.php';
if (isset($_GET['sno'])) {
    $sno = $_GET['sno'];
    $result = mysqli_query($con, "SELECT * FROM `add_patient` WHERE `sno` = '$sno' AND `dlt` = '0'");

    if ($result) {
        $patient = mysqli_fetch_assoc($result);
        echo json_encode($patient);
    } else {
        echo json_encode([]);
    }
}
?>
