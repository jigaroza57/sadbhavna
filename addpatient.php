<!doctype html>
<html lang="en">

<head>
  <title>Sadbhav General Hospital</title>
  <link rel="icon" type="image/png" href="assets/Logo.png" style="width: 50px;">

  <script src="sweetalert.min.js"></script>
  <style>
    .swal-text {
      font-size: 20px;
      font-weight: bold;
    }
  </style>
</head>

<body>
  <?php
  include 'connection.php';
  $no = $_POST['no'];
  $dept_drname = $_POST['dept_drname'];
  $dept_name = $_POST['dept_name'];
  $date = $_POST['date'];
  $time = $_POST['time'];
  $pname = $_POST['pname'];
  $lname = $_POST['lname'];
  $gender = $_POST['gender'];
  $dob = $_POST['dob'];
  $age = $_POST['age'];
  $wno = $_POST['wno'];
  $ono = $_POST['ono'];
  $weight = $_POST['weight'];
  $height = $_POST['height'];
  $address = $_POST['address'];
  $case_type = $_POST['case_type'];
  $fees = $_POST['fees'];
  $ref_dr = $_POST['ref_dr'];
  $status = $_POST['status'];
  $temp = $_POST['temp'];
  $pulse = $_POST['pulse'];
  $rr = $_POST['rr'];
  $bp = $_POST['bp'];
  $spo2 = $_POST['spo2'];

  if (isset($_POST['submit'])) {
    $sql = "INSERT INTO `add_patient`(`sno`, `dept_name`, `dr`, `cdate`, `name`, `gender`, `last_name`, `dob`,`age`, `wno`, `ono`, `weight`, `height`, `temprature`,`pulse`,`rr`,`bp`,`spo2`,`address`, `case_type`, `fees`, `ref`, `time`, `status`) VALUES ('$no','$dept_name','$dept_drname','$date','$pname','$gender','$lname','$dob','$age','$wno','$ono','$weight','$height','$temp','$pulse','$rr','$bp','$spo2','$address','$case_type','$fees','$ref_dr','$time','$status')";

    $result = mysqli_query($con, $sql);

    if ($result) {
      echo '<script>
      swal({
        text: "Patient Added successfully",
        
        icon: "success"}).then(okay => {
          if(okay){
                window.location.href="home.php";
          }
      });
      </script>';
    } else {
      echo '<script>
      swal({
        text: "Failed",
        icon: "warning"}).then(okay => {
          if(okay){
                window.location.href="addpatientform.php";
          }
      });
      </script>';
    }
  }
  ?>