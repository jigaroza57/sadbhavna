<?php
session_start();
include 'nav.php';
include "connection.php";
$pid = $_GET['id'];
$bill_no = $_GET['bill_no'];
$bill_date = $_GET['bill_date'];

$sql = "select * from opd_bill where sno ='$pid' AND bill_no = '$bill_no'";
$res = mysqli_query($con, $sql);

$sql_p = "select * from add_patient where sno ='$pid'";
$res_p = mysqli_query($con, $sql_p);
foreach ($res_p as $row_p) {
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
        <h2 class="mt-3 title_fnt">Edit OPD Receipt</h2>
        <br>
        <form action="edit_opd_bill_data.php" method="post">
            <div class="row">
                <div class="col-md-2">
                    <label class="form-label mt" for="form2Example1"><b>Patient ID:</b></label><br>
                    <input type="text" id="sno" name="sno" class="form-control form-control-sm" readonly value="<?php echo $pid; ?>" />
                </div>
                <div class="col-md-3" id="div_name">
                    <label class="form-label" for="form2Example1"><b>Patient Name :</b></label>
                    <input type="text" id="pname" name="pname" class="form-control form-control-sm" readonly placeholder="Patient Name" value="<?php echo $row_p['name']; ?>" />
                </div>
                <div class="col-md-2">
                    <label class="form-label mt" for="form2Example1"><b>Bill No.:</b></label>
                    <input type="text" id="bill_no" name="bill_no" class="form-control form-control-sm" placeholder="Bill No." value="<?php echo $bill_no; ?>" readonly />
                </div>
                <div class="col-md-2">
                    <label class="form-label mt" for="form2Example1"><b>Case Charge :</b></label>
                    <input type="text" class="form-control form-control-sm" name="case_charge" value="<?php echo $row_p['fees']; ?>" readonly />
                </div>
                <div class="col-md-3">
                    <label class="form-label mt" for="form2Example1"><b>Date:</b></label>
                    <input type="date" id="discharge_date" name="discharge_date" class="form-control form-control-sm" value="<?php echo $bill_date; ?>" />
                </div>
            </div>
            <br>
            <div class="row">
                <div class="row">
                    <div class="col-md-6"></div>
                    <div class="col-md-6">
                        <button style="float:right;" type="button" class="addnew align-items-right btn btn-md btn-success">Add New</button>
                    </div>
                </div>
                <br>
                <br>
                <div class="card">
                    <div class="card-body">
                        <div id="NewRow">
                            <?php
                            foreach ($res as $key => $row) {
                            ?>
                                <div class="input-group mb-1" style="display:flex;gap:10px;">
                                    <!-- Hidden input to hold the unique ID for each charge -->
                                    <input type="hidden" name="id-group[<?php echo $key; ?>][id]" value="<?php echo $row['id']; ?>">

                                    <!-- Input for charge name -->
                                    <input type="text" class="form-control" name="name-group[<?php echo $key; ?>][name]" placeholder="Enter Charge Name" value="<?php echo $row['charge_name']; ?>">

                                    <!-- Input for charge price -->
                                    <input type="number" class="form-control" name="price-group[<?php echo $key; ?>][price]" placeholder="Enter Charge Price" value="<?php echo $row['charge_price']; ?>">

                                    <!-- Button to remove charge -->
                                    <button type="button" class="btn btn-danger removenew" onclick="deleteCharge(<?php echo $row['id']; ?>)">
                                        <img src="assets/trash-solid.svg" style="height: 2vh;" alt="">
                                    </button>
                                </div>
                            <?php
                            }
                            ?>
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
            $('.addnew').click(function() {
                $('#NewRow').append(`
                <div class="input-group mb-1 " style="display:flex;gap:10px;">
                    <input type="text" class="form-control"  name="new_name-group[${index}][new_name]" placeholder="Enter Charge Name">
                    <input type="number" class="form-control"  name="new_price-group[${index}][new_price]" placeholder="Enter Charge Price">
                    <button type="button" class="btn btn-danger removenew"><img src="assets/trash-solid.svg" style="height: 2vh;" alt=""></button>
                </div>`);
                index++;
            });
            $('#NewRow').on('click', '.removenew', function() {
                $(this).closest('.input-group').remove();
            });
        });
    </script>
    <script>
        function deleteCharge(id) {
            if (confirm("Are you sure you want to delete this charge?")) {
                const xhr = new XMLHttpRequest();
                xhr.open("POST", "delete_opd_charge.php", true);
                xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
                xhr.onreadystatechange = function() {
                    if (xhr.readyState === 4 && xhr.status === 200) {
                        // Optionally refresh the page or update the total charge displayed
                        location.reload();
                    }
                };
                xhr.send("id=" + id + "&sno=<?php echo $sno; ?>&bill_no=<?php echo $bill_no; ?>");
            }
        }
    </script>
</body>

</html>