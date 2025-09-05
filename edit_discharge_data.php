<?php
include 'connection.php';

$sno = $_POST['sno'];
$dr = !empty($_POST['dr']) ? $_POST['dr'] : '123';
$doa = $_POST['doa'];
$toa = $_POST['toa'];
$pname = !empty($_POST['pname']) ? $_POST['pname'] : '123';
$age = !empty($_POST['age']) ? $_POST['age'] : '123';
$pro_diagnosis = !empty($_POST['pro_diagnosis']) ? $_POST['pro_diagnosis'] : '123';
$final_diagnosis = !empty($_POST['final_diagnosis']) ? $_POST['final_diagnosis'] : '123';
$clinical_history = !empty($_POST['clinical_history']) ? $_POST['clinical_history'] : '123';
$significant_past = !empty($_POST['significant_past']) ? $_POST['significant_past'] : '123';
$history_alcohlism = !empty($_POST['history_alcohlism']) ? $_POST['history_alcohlism'] : '123';
$investigation = !empty($_POST['investigation']) ? $_POST['investigation'] : '123';
$course = !empty($_POST['course']) ? $_POST['course'] : '123';
$opration = !empty($_POST['opration']) ? $_POST['opration'] : '123';
$treatment = !empty($_POST['treatment']) ? $_POST['treatment'] : '123';
$treatment_discharge = !empty($_POST['treatment_discharge']) ? $_POST['treatment_discharge'] : '123';
$condition = !empty($_POST['condition']) ? $_POST['condition'] : '123';
$advice = !empty($_POST['advice']) ? $_POST['advice'] : '123';
$diet = !empty($_POST['diet']) ? $_POST['diet'] : '123';
$followup_date = $_POST['resultInput'];
$followup_time = $_POST['followup_time'];
$date = $_POST['date_discharge'];
$time = $_POST['discharge_time'];
$tre_dr = !empty($_POST['tre_dr']) ? $_POST['tre_dr'] : '123';

// Build dynamic SQL query
$sql = "UPDATE `discharge_summary` SET 
            `sno`='$sno',
            `dr_name`='$dr',
            `name`='$pname',
            `doa`='$doa',
            `toa`='$toa',
            `age`='$age',
            `followup_date`='$followup_date',
            `followup_time`='$followup_time',
            `date`='$date',
            `time`='$time',
            `provisional_diagnosis`='$pro_diagnosis',
            `final_diagnosis`='$final_diagnosis',
            `clinical_history`='$clinical_history',
            `significant_past`='$significant_past',
            `history_alcohlism`='$history_alcohlism',
            `investigation`='$investigation',
            `course`='$course',
            `opration`='$opration',
            `treatment`='$treatment',
            `treatment_discharge`='$treatment_discharge',
            `condition_discharge`='$condition',
            `advice_discharge`='$advice',
            `diet_advice`='$diet',
            `treating_dr`='$tre_dr'
            WHERE sno = '$sno'";

$upd = "UPDATE `admit_patient` SET `date`='$doa', `time`='$toa' WHERE sno = '$sno'";

// Execute both queries
$result1 = mysqli_query($con, $upd);
$result2 = mysqli_query($con, $sql);

if ($result1 && $result2) {
  echo '<script>
                window.location.href="view_discharge.php";
              </script>';
} else {
  echo '<script>
                window.location.href="view_discharge.php";
              </script>';
}
?>
