<?php session_start();
$case_type = $_POST['case_type'];
$s_date = isset($_POST['s_date']) ? $_POST['s_date'] : null;
$e_date = isset($_POST['e_date']) ? $_POST['e_date'] : null;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Sadbhav General Hospital</title>
    <link rel="icon" type="image/png" href="assets/Logo.png" style="width: 50px;">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/bootstrap/css/font-bootstrap-icons.css">
    <link rel="stylesheet" href="assets/bootstrap/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="assets/bootstrap/css/bts-icon-all.min.css" />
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

        .title_fnt {
            color: black;
            font-size: 30px;
            letter-spacing: 2px;
            opacity: 0.6;
        }
    </style>
</head>

<body>
    <?php include 'nav.php'; ?>
    <!-- Main panel start -->
    <div class="container mt-4" style="border-radius: 4px; background-color: white; width: 100%;">
        <center>
            <h2 class="title_fnt"><?php echo $case_type; ?> List From (<?php echo date('d-m-Y', strtotime($s_date)); ?>) To (<?php echo date('d-m-Y', strtotime($e_date)); ?>)</h2>
        </center>
        <table id="example" class="table table-striped" style="width:100%">
            <thead>
                <tr>
                    <th scope="col">Bill No</th>
                    <th scope="col">Case Type</th>
                    <th scope="col">Patient Name</th>
                    <th scope="col">Dr. Name</th>
                    <th scope="col">Department</th>
                    <th scope="col">Mo. No.</th>
                    <th scope="col">Time</th>
                    <th scope="col">Status</th>
                    <th scope="col">OPD Charge</th>
                    <th scope="col">IPD Charge</th>
                    <th scope="col">Total Charge</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $sql = "SELECT * FROM add_patient WHERE cdate BETWEEN '$s_date' AND '$e_date'";
                if ($case_type) {
                    $sql .= " AND case_type = '$case_type'";
                }

                $result = mysqli_query($con, $sql);
                $total_final_charge = 0; // Variable to store the total charge for all patients

                foreach ($result as $row) {
                    $fees = $row["fees"];
                    $uniqueId = $row['sno'] . '_' . $row['name'] . '_' . $row['time']; // Unique identifier
                    $id = $row['id']; // Assuming 'id' is the field you want to match with add_patient's ID
                    $addPatientQuery = "SELECT wno FROM add_patient WHERE id = '$id'";
                    $addPatientResult = mysqli_query($con, $addPatientQuery);
                    $addPatientData = mysqli_fetch_assoc($addPatientResult);

                    // Fetch OPD bill details
                    $sno_bill = $row['sno'];
                    $opd_sql = "SELECT * FROM opd_bill WHERE sno='$sno_bill'";
                    $opd_res = mysqli_query($con, $opd_sql);
                    $bill_exists = false; // Flag to check if the bill exists
                    $opd_total_charge = 0; // Default OPD charge
                    foreach ($opd_res as $opd_row) {
                        if ($opd_row['sno'] == $row['sno']) {
                            $bill_exists = true;
                            $opd_total_charge = $opd_row['total_charge']; // Store OPD charge
                            break;
                        }
                    }

                    // Fetch IPD bill details
                    $ipd_sql = "SELECT * FROM bill WHERE sno='$sno_bill'";
                    $ipd_res = mysqli_query($con, $ipd_sql);
                    $ipd_bill_exists = false; // Flag to check if the bill exists
                    $ipd_total_charge = 0; // Default IPD charge
                    foreach ($ipd_res as $ipd_row) {
                        if ($ipd_row['sno'] == $row['sno']) {
                            $ipd_bill_exists = true;
                            $ipd_total_charge = $ipd_row['total_charge']; // Store IPD charge
                            break;
                        }
                    }

                    // Calculate total for this patient
                    $patient_total_charge = $opd_total_charge + $ipd_total_charge;

                    // Add patient's total charge to the full final charge
                    $total_final_charge += $patient_total_charge;
                ?>
                    <tr>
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
                                <?php echo  $opd_row['bill_no'] ?>
                            <?php
                            } else {
                            ?>
                                -
                            <?php
                            }
                            ?>
                        </td>
                        <td><?php echo  $row['case_type'] ?></td>
                        <td><?php echo  $row['name'] ?></td>
                        <td><?php echo  $row['dr'] ?></td>
                        <td><?php echo  $row['dept_name'] ?></td>
                        <td><?php echo $addPatientData['wno']; ?></td>
                        <td><?php echo  $row['time'] ?></td>
                        <td><?php echo  $row['status'] ?></td>
                        <td>
                            <b><?php echo $bill_exists ? $opd_total_charge : '-'; ?></b>
                        </td>
                        <td>
                            <b><?php echo $ipd_bill_exists ? $ipd_total_charge : '-'; ?></b>
                        </td>
                        <td>
                            <b><?php echo $patient_total_charge; ?></b>
                        </td>
                    </tr>
                <?php
                }

                ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="10"><b>Total Charge for All Patients:</b></td>
                    <td><b id="totalFinalCharge"></b></td> <!-- Placeholder for total charge -->
                </tr>
            </tfoot>
        </table>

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
                var total_final_charge = <?php echo $total_final_charge; ?>; // PHP variable

                $('#example').DataTable({
                    dom: 'Blfrtip',
                    buttons: [{
                            extend: 'copy',
                            className: 'custom-button',
                            customize: function(data) {
                                // Append total charge at the end of the data
                                data += '\n\nTotal Charge for All Patients: ' + total_final_charge;
                                return data;
                            }
                        },
                        {
                            extend: 'pdf',
                            className: 'custom-button',
                            customize: function(doc) {
                                // Add a blank line before the total charge
                                doc.content.push({
                                    text: ' '
                                });

                                // Add total charge row manually to the PDF
                                doc.content.push({
                                    table: {
                                        widths: ['*', '*', '*', '*', '*', '*', '*', '*', '*', 'auto'],
                                        body: [
                                            [{
                                                    text: '',
                                                    colSpan: 9
                                                }, {}, {}, {}, {}, {}, {}, {}, {},
                                                {
                                                    text: 'Total Charge for All Patients: ' + total_final_charge,
                                                    bold: true
                                                }
                                            ]
                                        ]
                                    },
                                    margin: [0, 20, 0, 0] // Optional: Adjust margin
                                });
                            }
                        },
                        {
                            extend: 'csv',
                            className: 'custom-button',
                            customize: function(csvData) {
                                // Append total charge at the end of CSV data
                                return csvData + '\n\n, , , , , , , , ,Total Charge for All Patients: ' + total_final_charge;
                            }
                        },
                        {
                            extend: 'excel',
                            className: 'custom-button',
                            customize: function(xlsx) {
                                // Add a blank line in the Excel sheet before the total charge
                                var sheet = xlsx.xl.worksheets['sheet1.xml'];
                                var lastRow = $('row', sheet).last(); // Find the last row
                                var rowNum = parseInt(lastRow.attr('r')) + 1; // Get row number and increment
                                var totalChargeRow = '<row r="' + rowNum + '"><c t="inlineStr" r="A' + rowNum + '"><is><t>Total Charge for All Patients:</t></is></c><c r="J' + rowNum + '"><v>' + total_final_charge + '</v></c></row>';

                                sheet.childNodes[0].childNodes[1].innerHTML += totalChargeRow;
                            }
                        }
                    ],
                    footerCallback: function(row, data, start, end, display) {
                        // Place the total charge in the footer before export
                        var api = this.api();
                        $(api.column(10).footer()).html('<b>' + total_final_charge + '</b>');
                    }
                });

                // Also update the footer on page load for the visual table
                $('#totalFinalCharge').html(total_final_charge);
            });
        </script>
    </div><br><br><br><br><br>
    <?php include 'footer.php'; ?>
</body>

</html>