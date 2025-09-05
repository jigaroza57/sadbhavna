<?php
include 'connection.php';
if (isset($_GET['sno'])) {
    $sno = $_GET['sno'];
    $result = mysqli_query($con, "SELECT * FROM `admit_patient` WHERE `sno` = '$sno'");
    if ($result) {
        $patient = mysqli_fetch_assoc($result);
        echo json_encode($patient);
    } else {
        echo json_encode([]);
    }
}
?>
