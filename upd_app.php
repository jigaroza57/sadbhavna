<!doctype html>
<html lang="en">

<head>
  <title>Sadbhav General Hospital</title>
  <link rel="icon" type="image/png" href="assets/Logo.png" style="width: 50px;">
  <!-- alert -->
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
  $id_no = $_POST['id_no'];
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
    $upd = "UPDATE `add_patient` SET `dept_name`='$dept_name',`dr`='$dept_drname',`cdate`='$date',`name`='$pname',`gender`='$gender',`last_name`='$lname',`dob`='$dob',`age`='$age',`wno`='$wno',`ono`='$ono',`weight`='$weight',`height`='$height',`temprature`='$temp',`pulse`='$pulse',`rr`='$rr',`bp`='$bp',`spo2`='$spo2',`address`='$address',`case_type`='$case_type',`fees`='$fees',`ref`='$ref_dr',`time`='$time',`status`='$status' WHERE id = '$id_no'";
    $result = mysqli_query($con, $upd);
    if ($result) {
      echo '<script>
            window.location.href="home.php";
  </script>';
    } else {
      echo '<script>
            window.location.href="home.php";
  </script>';
    }
  }
  ?>
</body>

</html>