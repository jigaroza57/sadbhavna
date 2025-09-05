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
    <center> <h2 class="title_fnt">Admited Patient List</h2></center>
        <br>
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
                    <th>DR.Name</th>
                    <th>Edit</th>
                    <th>Discharge Summary</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM `admit_patient` where status='0' ORDER BY id desc";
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
                            <a href="edit_admit.php?_id=<?php echo $sno; ?>">
                                <button class="btn btn-md btn-success">
                                    <img src="assets/pen-to-square-regular.svg" style="height: 2vh;" alt="">
                                </button>
                            </a>
                        </td>
                        <td>
                            <a href="discharge_summary.php?_id=<?php echo $sno; ?>">
                                <button class="btn btn-md btn-primary">
                                    <img src="assets/pen-to-square-regular.svg" style="height: 2vh;" alt="">
                                </button>
                            </a>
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
                            className: 'custom-button',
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