<?php
session_start();
include 'nav.php';
$pid = $_GET['_id'];
$pname = $_GET['name'];

include "connection.php";
$query = "SELECT `bill_no` FROM `bill` ORDER BY `id` DESC LIMIT 1"; // Limit the query to 1 result
$result = mysqli_query($con, $query) or die(mysqli_error($con));
$row_bill = mysqli_fetch_array($result);

$sql = "select * from admit_patient where sno ='$pid'";
$res = mysqli_query($con, $sql);
foreach ($res as $row) {
}

if ($row_bill === null) {
    // No entry in the database, set the bill number to SGH-001
    $number = "SGH-D01";
} else {
    // Extract the numeric part of the bill_no
    preg_match('/\d+$/', $row_bill['bill_no'], $matches);
    if (!empty($matches)) {
        // Increment the numeric part and pad it to 3 digits
        $idd = intval($matches[0]);
        $no = str_pad($idd + 1, 2, '0', STR_PAD_LEFT);
        $number = 'SGH-D' . $no;
    } else {
        // If no numeric part is found, fallback to SGH-001
        $number = "SGH-D01";
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Generate Bill</title>
    <style>
        .title_fnt {
            color: black;
            font-size: 40px;
            letter-spacing: 2px;
            opacity: 0.6;
        }
    </style>
</head>

<body>
    <br>
    <div class="container" style="background-color:white;padding:20px;">
        <h2 class="mt-3 title_fnt">Discharge Bill</h2>
        <br>
        <form action="bill_data.php" method="post">
            <div class="row">
                <div class="col-md-2">
                    <label class="form-label mt" for="form2Example1"><b>Patient ID:</b></label><br>
                    <input type="text" id="sno" name="sno" class="form-control form-control-sm" readonly value="<?php echo $pid; ?>" />
                </div>
                <div class="col-md-3" id="div_name">
                    <label class="form-label" for="form2Example1"><b>Patient Name :</b></label>
                    <input type="text" id="pname" name="pname" class="form-control form-control-sm" readonly placeholder="Patient Name" value="<?php echo $pname; ?>" />
                </div>
                <div class="col-md-2">
                    <label class="form-label mt" for="form2Example1"><b>Bill No.:</b></label>
                    <input type="text" id="bill_no" name="bill_no" class="form-control form-control-sm" value="<?php echo $number; ?>" placeholder="Bill No." readonly />
                </div>
                <div class="col-md-2">
                    <label class="form-label mt" for="form2Example1"><b>Bed Charge.:</b></label>
                    <input type="text" class="form-control form-control-sm" name="bed_charge" value="<?php echo $row['room_price']; ?>" readonly />
                </div>
                <div class="col-md-3">
                    <label class="form-label mt" for="form2Example1"><b>Discharge Date:</b></label>
                    <input type="date" id="discharge_date" name="discharge_date" class="form-control form-control-sm" value="<?php echo date('Y-m-d'); ?>" />
                </div>
            </div>
            <br>
            <div class="row">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <label class="form-label mt" for="form2Example1">
                                    <h4>Extra Charges:</h4>
                                </label>
                            </div>
                            <div class="col-md-6">
                                <button style="float:right;" type="button" class="addnew align-items-right btn btn-md btn-success">Add New</button>
                            </div>
                        </div>
                        <div id="Charge">
                            <div class="input-group mb-1" style="display:flex;gap:10px;">
                                <select class="form-control" name="name-group[0][name]">
                                    <option value="Doctor Fees">Doctor Fees</option>
                                    <option value="Procedure Charge">Procedure Charge</option>
                                    <option value="O2 Charge">O2 Charge</option>
                                    <option value="RBS Charge">RBS Charge</option>
                                    <option value="ECG Charge">ECG Charge</option>
                                    <option value="Monitor Charg">Monitor Charg</option>
                                    <option value="Ventilator Charge">Ventilator Charge</option>
                                    <option value="Nebulizer Charge">Nebulizer Charge</option>
                                    <option value="Nursing Staff">Nursing Staff</option>
                                    <option value="Doctor Charge">Doctor Charge</option>
                                    <option value="Dressing Charge">Dressing Charge</option>
                                </select>
                                <!-- <input type="text" class="form-control" required name="name-group[0][name]" placeholder="Enter Charge Name"> -->
                                <input type="number" class="form-control" name="price-group[0][price]" placeholder="Enter Charge Price">
                                <button type="button" class="addSize align-items-right btn btn-md btn-success"><i class="fa-solid fa-plus"></i></button>
                            </div>
                        </div>
                        <div id="NewRow">

                        </div>
                    </div>
                </div>
            </div><br>
            <div class="row">
                <div class="col-md-10"></div>
                <div class="col-md-2">
                    <!-- <center> -->
                    <button style="float:right;background-color:#546e93;color:white;border:2px solid #B08C4A; width:100px;" type="submit" class="btn btn-lg">Save</button>
                    <!-- </center> -->
                </div>
            </div>
        </form>
    </div>
    <script>
        $(document).ready(function() {
            let index = 1; // Start from 1 since 0 is already used
            $('.addSize').click(function() {
                $('#Charge').append(`
                <div class="input-group mb-1 " style="display:flex;gap:10px;">
                     <select class="form-control" name="name-group[${index}][name]">
                                    <option value="Doctor Fees">Doctor Fees</option>
                                    <option value="Procedure Charge">Procedure Charge</option>
                                    <option value="O2 Charge">O2 Charge</option>
                                    <option value="RBS Charge">RBS Charge</option>
                                    <option value="ECG Charge">ECG Charge</option>
                                    <option value="Monitor Charg">Monitor Charg</option>
                                    <option value="Ventilator Charge">Ventilator Charge</option>
                                    <option value="Nebulizer Charge">Nebulizer Charge</option>
                                    <option value="Nursing Staff">Nursing Staff</option>
                                    <option value="Doctor Charge">Doctor Charge</option>
                                    <option value="Dressing Charge">Dressing Charge</option>
                                </select>
                    <input type="number" class="form-control"  name="price-group[${index}][price]" placeholder="Enter Charge Price">
                    <button type="button" class="btn btn-danger removeRow"><img src="assets/trash-solid.svg" style="height: 2vh;" alt=""></button>
                </div>`);
                index++;
            });

            $('.addnew').click(function() {
                $('#NewRow').append(`
                <div class="input-group mb-1 " style="display:flex;gap:10px;">
                    <input type="text" class="form-control"  name="name-group[${index}][name]" placeholder="Enter Charge Name">
                    <input type="number" class="form-control"  name="price-group[${index}][price]" placeholder="Enter Charge Price">
                    <button type="button" class="btn btn-danger removenew"><img src="assets/trash-solid.svg" style="height: 2vh;" alt=""></button>
                </div>`);
                index++;
            });
            // Remove row
            $('#Charge').on('click', '.removeRow', function() {
                $(this).closest('.input-group').remove();
            });
            $('#NewRow').on('click', '.removenew', function() {
                $(this).closest('.input-group').remove();
            });
        });
    </script>
</body>

</html>