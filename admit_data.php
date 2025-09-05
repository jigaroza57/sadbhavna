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

$sql = "INSERT INTO `admit_patient`(`sno`, `dr_name`, `name`,`room_no`,`room_price`, `room_type`, `bed_no`,`date`, `time`) VALUES ('$sno','$dr','$pname','$room_no','$room_price','$room','$bed','$date','$time')";
$result = mysqli_query($con, $sql);

if ($result) {
     echo '<script>
     window.location.href="admit_patient.php";
     </script>';
} else {
     echo '<script>
     window.location.href="admit_patient.php";
     </script>';
}
