<?php
session_start();
include 'nav.php';
include "connection.php";
$pid = $_GET['_id'];
$pname = $_GET['name'];

$sql = "select * from add_patient where sno ='$pid'";
$res = mysqli_query($con,$sql);
foreach($res as $row){}

$query = "SELECT `bill_no` FROM `opd_bill` ORDER BY `id` DESC LIMIT 1"; // Limit the query to 1 result
$result = mysqli_query($con, $query) or die(mysqli_error($con));
$row_bill = mysqli_fetch_array($result);

if ($row_bill === null) {
    // No entry in the database, set the bill number to SGH-001
    $number = "SGH-O01";
} else {
    // Extract the numeric part of the bill_no
    preg_match('/\d+$/', $row_bill['bill_no'], $matches);
    if (!empty($matches)) {
        // Increment the numeric part and pad it to 3 digits
        $idd = intval($matches[0]);
        $no = str_pad($idd + 1, 2, '0', STR_PAD_LEFT);
        $number = 'SGH-O' . $no;
    } else {
        // If no numeric part is found, fallback to SGH-001
        $number = "SGH-O01";
    }
}

// Now $number will contain the incremented bill number like SGH-003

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
        <h2 class="mt-3 title_fnt">OPD Receipt</h2>
        <br>
        <form action="opd_bill_data.php" method="post">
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
                    <input type="text" id="bill_no" name="bill_no" class="form-control form-control-sm" placeholder="Bill No." value="<?php echo $number; ?>" readonly />
                </div>
                <div class="col-md-2">
                    <label class="form-label mt" for="form2Example1"><b>Case Charge.:</b></label>
                    <input type="text" class="form-control form-control-sm" name="case_charge" value="<?php echo $row['fees']; ?>" readonly />
                </div>
                <div class="col-md-3">
                    <label class="form-label mt" for="form2Example1"><b>Date:</b></label>
                    <input type="date" id="discharge_date" name="discharge_date" class="form-control form-control-sm" value="<?php echo date('Y-m-d'); ?>" />
                </div>
            </div>
            <br>
            <div class="row">
                <div class="card">
                    <div class="card-body">
                        <div id="NewRow">
                            <div class="input-group mb-1" style="display:flex;gap:10px;">
                                <input type="text" class="form-control" name="name-group[0][name]" placeholder="Enter Charge Name">
                                <!-- <input type="text" class="form-control" name="name-group[0][name]" placeholder="Enter Charge Name"> -->
                                <input type="number" class="form-control" name="price-group[0][price]" placeholder="Enter Charge Price">
                                <button type="button" class="addSize align-items-right btn btn-md btn-success"><i class="fa-solid fa-plus"></i></button>
                            </div>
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
                $('#NewRow').append(`
                <div class="input-group mb-1 " style="display:flex;gap:10px;">
                    <input type="text" class="form-control"  name="name-group[${index}][name]" placeholder="Enter Charge Name">
                    <input type="number" class="form-control"  name="price-group[${index}][price]" placeholder="Enter Charge Price">
                    <button type="button" class="btn btn-danger removenew"><img src="assets/trash-solid.svg" style="height: 2vh;" alt=""></button>
                </div>`);
                index++;
            });

            $('#NewRow').on('click', '.removenew', function() {
                $(this).closest('.input-group').remove();
            });
        });
    </script>
</body>

</html>