<?php
include 'connection.php';

$sno = $_POST['sno'];
$dr = $_POST['dr'];
$pname = $_POST['pname'];
$room_no = $_POST['room_no'];
$room_price = $_POST['room_price'];
$room = $_POST['room'];
$bed = $_POST['bed'];
$date = $_POST['date'];
$time = $_POST['time'];

$sql = "UPDATE `admit_patient` SET `sno`='$sno',`dr_name`='$dr',`name`='$pname',`room_no`='$room_no',`room_price`='$room_price',`room_type`='$room',`bed_no`='$bed',`date`='$date',`time`='$time' WHERE sno = '$sno' ";
$result = mysqli_query($con,$sql);

if($result)
{
     echo '<script>
     window.location.href="view_admit.php";
     </script>';
}
else
{
     echo '<script>
     window.location.href="view_admit.php";
     </script>';
}
?>