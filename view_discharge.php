<?php session_start();
include 'nav.php';
include 'connection.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>View Patient</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/bootstrap/css/font-bootstrap-icons.css">
    <link rel="stylesheet" href="assets/bootstrap/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="assets/bootstrap/css/bts-icon-all.min.css" />
    <style>
        .custom-button {
            padding: 10px;
            /* Adjust the values as needed */
            margin: 5px;
            /* Optional: add margin around buttons */
            font-size: 14px;
            /* Optional: adjust font size */
        }

        .title_fnt {
            color: black;
            font-size: 40px;
            letter-spacing: 2px;
            opacity: 0.6;
        }
    </style>
</head>

<body>
    <!-- Main panel start -->
    <div class="container mt-4" style="border-radius: 4px; background-color: white; width: 100%;">
        <center>
            <h2 class="title_fnt">Discharged Patient List</h2>
        </center>

        <table id="example" class="table table-striped" style="width:100%">
            <thead>
                <tr>
                    <th>Sno</th>
                    <th>Bed No.</th>
                    <th>Room Type</th>
                    <th>Room Price</th>
                    <th>Name</th>
                    <th>Date</th>
                    <th>Time</th>
                    <th>Dr.Name</th>
                    <th>Discharge Summary</th>
                    <th>Edit</th>
                    <th>Generate Bill</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM `admit_patient` where status='1' ORDER BY id desc";
                $result = mysqli_query($con, $sql);
                foreach ($result as $row) {
                    $sno = $row["sno"];
                    $bed_no = $row["bed_no"];
                    $room_type = $row["room_type"];
                    $name = $row["name"];
                    $date = $row["date"];
                    $time = $row["time"];
                    // Convert the time to AM/PM format
                    $time_formatted = date("g:i A", strtotime($time));
                    $dr = $row["dr_name"];
                    $diagnosis = $row["diagnosis"];
                    $admitted = $row["admitted"];
                ?>
                    <tr>
                        <td><?php echo $sno ?></td>
                        <td><?php echo $bed_no ?></td>
                        <td><?php echo $room_type ?></td>
                        <td><?php echo $row['room_price'] ?></td>
                        <td><?php echo $name ?></td>
                        <td><?php echo $date ?></td>
                        <td><?php echo $time_formatted ?></td>
                        <td><?php echo $dr ?></td>
                        <td>
                            <a target="_blank" href='discharge_card.php?_id=<?php echo $row['sno'] ?>' style="text-decoration: none;" class="text-light">
                                <button class="btn btn-primary" name="view">
                                    <img src="assets/eye-solid.svg" style="height: 2vh;" alt="">
                                </button>
                            </a>
                        </td>
                        <td>
                            <a href="edit_discharge.php?_id=<?php echo $sno; ?>">
                                <button class="btn btn-md btn-success">
                                    <img src="assets/pen-to-square-regular.svg" style="height: 2vh;" alt="">
                                </button>
                            </a>
                        </td>
                        <td>
                            <?php
                            $sno_bill = $row['sno'];
                            $opd_sql = "SELECT * FROM bill WHERE sno='$sno_bill'";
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
                                <a target="_blank" href="print_bill.php?id=<?php echo $sno_bill; ?>&bill_no=<?php echo $opd_row['bill_no']; ?>">
                                    <button class="btn btn-primary">Print <img src="assets/receipt-solid.svg" style="height: 2vh;" alt=""></button>
                                </a>
                                <a href="edit_discharge_bill.php?id=<?php echo $row['sno']; ?>&bill_no=<?php echo $opd_row['bill_no']; ?>&discharge_date=<?php echo $opd_row['discharge_date']; ?>">
                                    <button class="btn btn-success">Edit <img src="assets/receipt-solid.svg" style="height: 2vh;" alt=""></button>
                                </a>
                            <?php
                            } else {
                            ?>
                                <a href="generate_bill_idwise.php?_id=<?php echo $sno ?>&name=<?php echo $name ?>">
                                    <button class="btn btn-primary">
                                        Bill
                                        <img src="assets/receipt-solid.svg" style="height: 2vh;" alt="">
                                    </button>
                                </a>
                            <?php
                            }
                            ?>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
        <!-- jQuery -->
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
                            className: 'custom-button', // Add the custom class

                            exportOptions: {
                                columns: [0, 1, 2, 3, 4, 5, 6, 7]
                            }
                        },
                        {
                            extend: 'pdf',
                            className: 'custom-button',
                            exportOptions: {
                                columns: [0, 1, 2, 3, 4, 5, 6, 7]
                            }
                        },
                        {
                            extend: 'csv',
                            className: 'custom-button',
                            exportOptions: {
                                columns: [0, 1, 2, 3, 4, 5, 6, 7]
                            }
                        },
                        {
                            extend: 'excel',
                            className: 'custom-button',
                            exportOptions: {
                                columns: [0, 1, 2, 3, 4, 5, 6, 7]
                            }
                        }
                    ]
                });
            });
        </script>
    </div><br><br><br><br><br><br><br><br>
    <?php include 'footer.php'; ?>
</body>

</html>