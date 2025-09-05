<?php
session_start();
include 'connection.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sadbhav General Hospital</title>
    <link rel="icon" type="image/png" href="assets/Logo.png" style="width: 50px;">
    <link rel="stylesheet" href="assets/bootstrap/css/dataTables.bootstrap5.min.css">
    <script>
        $(function() {
            $(".datepicker").datepicker();
            format: 'd-m-Y'
        });
    </script>
    <style>
        .form-inline {
            float: right !important;

        }
        .custom-button {
            padding: 10px;
            /* Adjust the values as needed */
            margin: 5px;
            /* Optional: add margin around buttons */
            font-size: 14px;
            /* Optional: adjust font size */
        }
    </style>
</head>

<body>
    <?php include 'nav.php'; ?>
    <!-- main penal start -->
    <div class="container  mt-4" style="border-radius:4px; background-color: white;">
        <br>
        <div class="row">
            <div class="col-md-6"></div>
            <div class="col-md-6">
                <form method="post" action="home2.php" class="form-inline">
                    <div class="form-group">
                        <select class="form-control form-control-sm" id="dept_name" name="dept_name">
                            <option value="">Select Department</option>
                            <?php
                            $sql = mysqli_query($con, "SELECT * FROM `department` where dlt = '0'");
                            while ($row = mysqli_fetch_array($sql)) {
                            ?>
                                <option value='<?php echo $row['dept_name']; ?>'>
                                    <?php echo $row['dept_name']; ?>
                                </option>
                            <?php } ?>
                        </select>&nbsp;
                        <input type="date" class="form-control form-control-sm" name="date">&nbsp;
                        <input class="btn btn-sm" type="submit" id="submit" name="submit" style="background-color:#546E93; color:white; border: solid #bb9042;" value="Set">
                    </div>
                </form>
            </div>
            <div class="table-responsive tab-pane fade show active" id="tab-pane-1">
                <table id="example" class="table table-striped">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Case Type</th>
                            <th scope="col">Patient Name</th>
                            <th scope="col">Dr. Name</th>
                            <th scope="col">Department</th>
                            <th scope="col">Mo. No.</th>
                            <th scope="col">Time</th>
                            <th scope="col">Status</th>
                            <th scope="col">OPD Receipt</th>
                            <th scope="col">Print</th>
                            <th scope="col">View</th>
                            <th scope="col">Delete</th>
                        </tr>
                    </thead>
                    <tbody id="dataTable">
                        <?php
                        $date = date('Y-m-d');
                        $sql = "SELECT * from add_patient where cdate= '$date' ORDER BY id desc"; // Sort by created_at in descending order for each group (status)
                        $result = mysqli_query($con, $sql);
                        $p = 0;
                        $s = 0;
                        foreach ($result as $row) {
                            if ($row['status'] != 'SEEN') {
                                $p++;
                            } else {
                                $s++;
                            }
                            $tp = $p + $s;
                            $fees = $row["fees"];
                            $uniqueId = $row['sno'] . '_' . $row['name'] . '_' . $row['time']; // Unique identifier
                            $id = $row['id']; // Assuming 'id' is the field you want to match with add_patient's ID
                            $addPatientQuery = "SELECT wno FROM add_patient WHERE id = '$id'";
                            $addPatientResult = mysqli_query($con, $addPatientQuery);
                            $addPatientData = mysqli_fetch_assoc($addPatientResult);
                        ?>
                            <tr>
                                <td><?php echo $row['sno'] ?></td>
                                <td><?php echo  $row['case_type'] ?></td>
                                <td><?php echo  $row['name'] ?></td>
                                <td><?php echo  $row['dr'] ?></td>
                                <td><?php echo  $row['dept_name'] ?></td>
                                <td><?php echo $addPatientData['wno']; ?></td>
                                <td><?php echo  $row['time'] ?></td>
                                <td><?php echo  $row['status'] ?></td>
                                <td>
                                    <?php
                                    $sno_bill = $row['sno'];
                                    $name = $row['name'];
                                    $opd_sql = "SELECT * FROM opd_bill WHERE sno='$sno_bill'";
                                    $opd_res = mysqli_query($con, $opd_sql);
                                    $bill_exists = false; // Flag to check if the bill exists
                                    foreach ($opd_res as $opd_row) {
                                        if ($opd_row['sno'] == $row['sno']) {
                                            $bill_exists = true;
                                            break;
                                        }
                                    }
                                    if ($bill_exists) {
                                    ?>
                                        <a target="_blank" href="print_opd_bill.php?id=<?php echo $row['sno']; ?>&bill_no=<?php echo $opd_row['bill_no']; ?>">
                                            <button class="btn btn-primary">Print <img src="assets/receipt-solid.svg" style="height: 2vh;" alt=""></button>
                                        </a>
                                        <a href="edit_opd_bill.php?id=<?php echo $row['sno']; ?>&bill_no=<?php echo $opd_row['bill_no']; ?>&bill_date=<?php echo $opd_row['bill_date'];?>">
                                        <button class="btn btn-success">Edit <img src="assets/receipt-solid.svg" style="height: 2vh;" alt=""></button>
                                        </a>
                                    <?php
                                    } else {
                                    ?>
                                        <a href="generate_opd_bill.php?_id=<?php echo $sno_bill ?>&name=<?php echo $name ?>">
                                            <button class="btn btn-primary">
                                                Bill
                                                <img src="assets/receipt-solid.svg" style="height: 2vh;" alt="">
                                            </button>
                                        </a>
                                    <?php
                                    }
                                    ?>
                                </td>
                                <td>
                                    <a target="_blank" href='prescription.php?_id=<?php echo $row['id'] ?>' style="text-decoration: none;" class="text-light">
                                        <button class="btn btn-primary" name="view">
                                            <img src="assets/receipt-solid.svg" style="height: 2vh;" alt="">
                                        </button>
                                    </a>
                                </td>
                                <td>
                                    <a href='view_app.php?_id=<?php echo $row['id'] ?>' style="text-decoration: none;" class="text-light">
                                        <button class="btn btn-primary" name="view">
                                            <img src="assets/eye-solid.svg" style="height: 2vh;" alt="">
                                        </button>
                                    </a>
                                </td>
                                <?php
                                if ($row['status'] != 'SEEN') {
                                ?>
                                    <td><a href='dlt_appointment.php?_id=<?php echo $row['id'] ?>'>
                                            <button class="btn btn-danger" name="view">
                                                <img src="assets/trash-solid.svg" style="height: 2vh;" alt="">

                                            </button></a></td>
                                <?php
                                } else {
                                ?>
                                    <td><a hidden href='dlt_appointment.php?_id=<?php echo $row['id'] ?>'>
                                            <button class="btn btn-danger" name="view">
                                                <img src="assets/trash-solid.svg" style="height: 2vh;" alt="">

                                            </button></a>
                                    </td>
                                <?php
                                }
                                ?>

                            </tr>
                        <?php
                        }
                        echo '<span class="mb-3" style="color:green;font-size:25px;">(Total Appointment : <b>' . $tp . '</b> ) </span>';
                        ?>

                    </tbody>
                </table>
            </div>

        </div>
        <!-- </div> -->
    </div>
    </div><br><br><br><br><br><br>
    <script src="assets/bootstrap/js/jquery.dataTables.min.js"></script>
    <script src="assets/bootstrap/js/dataTables.bootstrap5.min.js"></script>
    <script src="assets/bootstrap/js/dataTables.buttons.min.js"></script>
    <script src="assets/bootstrap/js/buttons.bootstrap5.min.js"></script>
    <script src="assets/bootstrap/js/jszip.min.js"></script>
    <script src="assets/bootstrap/js/pdfmake.min.js"></script>
    <script src="assets/bootstrap/js/vfs_fonts.js"></script>
    <script src="assets/bootstrap/js/buttons.html5.min.js"></script>
    <script src="assets/bootstrap/js/buttons.print.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#example').DataTable({
                "ordering": false, // Disable sorting
                dom: 'Blfrtip',
                buttons: [{
                        extend: 'copy',
                        className: 'custom-button',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5]
                        }
                    },
                    {
                        extend: 'pdf',
                        className: 'custom-button',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5]
                        }
                    },
                    {
                        extend: 'csv',
                        className: 'custom-button',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5]
                        }
                    },
                    {
                        extend: 'excel',
                        className: 'custom-button',
                        exportOptions: {
                            columns: [0, 1, 2, 3, 4, 5]
                        }
                    }
                ]
            });
        });
    </script>
    <?php include 'footer.php'; ?>
</body>

</html>