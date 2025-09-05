<?php
include 'connection.php';
$sno = $_GET['id'];
$bill_no = $_GET['bill_no'];

$sql = "SELECT * FROM opd_bill WHERE sno = '$sno' AND bill_no = '$bill_no'";
$result = mysqli_query($con, $sql);
if (mysqli_num_rows($result) > 0) {
    foreach ($result as $data) {
        // Handle data
    }
}

$rmm = "SELECT * FROM add_patient WHERE sno = '$sno'";
$res_rmm = mysqli_query($con, $rmm);
foreach ($res_rmm as $row_rmm) {
    // Handle additional patient data
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>Sadbhav General Hospital</title>
    <link rel="icon" type="image/png" href="assets/Logo.png" style="width: 50px;">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        table {
            margin-top: 1%;
            width: 70%;
            border-collapse: collapse;
        }

        tr {
            border: 2px solid black;
        }

        th,
        td {
            padding: 8px;
            text-align: center;
        }
    </style>
</head>

<body>
    <center>
        <!DOCTYPE html>
        <html lang="en">

        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Print Table</title>
            <style>
                .table {
                    cursor: pointer;
                }
            </style>
        </head>

        <body>
            <table class="table" id="mytable2" onclick="printTable()">
                <tr>
                    <td style="text-align: left;">
                        <div style="display: flex; align-items: center;">
                            <img src="assets/Logo.png" height="70px" width="70px" style="margin-right: 20px;">
                        </div>
                    </td>
                    <td colspan="3">
                        <div>
                            <b>
                                <center>SADBHAV GENERAL HOSPITAL</center>
                            </b><br>
                            Chitra-Sidsar Road, Bhavnagar<br>
                            Mo: 9727921001, 9228121001
                        </div>
                    </td>
                </tr>
                <tr>
                    <td style="text-align: justify;">
                        <b><?php echo "Patient Name : "; ?></b>
                    </td>
                    <td colspan="2" style="text-align: justify;">
                        <b><?php echo ucfirst($row_rmm['name']); ?></b>
                    </td>
                    <td style="text-align: justify;">
                        <b><?php echo "Id: " . $data['sno']; ?></b>
                    </td>
                </tr>
                <tr>
                    <td style="text-align: justify;">
                        <b>
                            <?php echo "Sex/Age: "; ?><br>
                            <?php echo "Dr. Name: "; ?><br>
                            <?php echo "Bill No.: "; ?><br>
                            <?php echo "Date: "; ?><br>
                        </b>
                    </td>
                    <td style="text-align: justify;">
                        <b>
                            <?php echo $row_rmm['gender'] . "/" . $row_rmm['age']; ?><br>
                            <?php echo $row_rmm['dr']; ?><br>
                            <?php echo $data['bill_no']; ?><br>
                            <?php
                            $originalDate = $data['bill_date'];
                            list($year, $month, $day) = explode('-', $originalDate);
                            $formattedDate = $day . '-' . $month . '-' . $year;
                            echo $formattedDate;
                            ?>
                        </b>
                    </td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align: center;"><b>Particular</b></td>
                    <td style="text-align: center;"><b>Amount</b></td>
                </tr>
                <tr>
                    <td colspan="2" style="text-align: center;">
                        <div>
                            <?php
                            $total = 0;
                            $chargesDisplayed = false; // Track if any charges are displayed

                            // Check if $result has data and whether charge_price and charge_name are available
                            if (!empty($result)) {
                                foreach ($result as $row) {
                                    if (!empty($row['charge_price']) && !empty($row['charge_name'])) {
                                        $total += $row['charge_price'];
                                        echo "<b>" . $row['charge_name'] . "</b><br>";
                                        $chargesDisplayed = true; // Set flag to true
                                    }
                                }
                            }

                            // If no charges were displayed from $result, show only Case Charge
                            if ($chargesDisplayed) {
                                echo "<b>Case Charge</b><br>";
                            }else{
                                echo "<b>Case Charge</b><br>";
                            }
                        
                            ?>
                        </div>
                    </td>
                    <td style="text-align: center;">
                        <div>
                            <?php
                            // Check if $result has data and output prices if available
                            if (!empty($result)) {
                                foreach ($result as $row) {
                                    if (!empty($row['charge_price'])) {
                                        echo $row['charge_price'] . ".00<br>";
                                    }
                                }
                            }

                            // If no valid charges were found, output only fees
                            if (!$chargesDisplayed) {
                                echo $row_rmm['fees'] . ".00<br>";
                                $total += $row_rmm['fees']; // Add fees to total
                            }

                            // If charges were found, also add fees to total
                            if ($chargesDisplayed) {
                                $total += $row_rmm['fees']; // Always add fees to the total
                                echo $row_rmm['fees'] . ".00<br>"; // Display fees
                            }
                            ?>
                        </div>
                    </td>
                </tr>


                <tr>
                    <td colspan="2"><b>Total Rs.</b></td>
                    <td style="text-align: center;">
                        <b><?php echo $total; ?>.00</b><br>
                        <?php
                        function numberToWords($total)
                        {
                            $words = array(
                                '0' => 'Zero',
                                '1' => 'One',
                                '2' => 'Two',
                                '3' => 'Three',
                                '4' => 'Four',
                                '5' => 'Five',
                                '6' => 'Six',
                                '7' => 'Seven',
                                '8' => 'Eight',
                                '9' => 'Nine',
                                '10' => 'Ten',
                                '11' => 'Eleven',
                                '12' => 'Twelve',
                                '13' => 'Thirteen',
                                '14' => 'Fourteen',
                                '15' => 'Fifteen',
                                '16' => 'Sixteen',
                                '17' => 'Seventeen',
                                '18' => 'Eighteen',
                                '19' => 'Nineteen',
                                '20' => 'Twenty',
                                '30' => 'Thirty',
                                '40' => 'Forty',
                                '50' => 'Fifty',
                                '60' => 'Sixty',
                                '70' => 'Seventy',
                                '80' => 'Eighty',
                                '90' => 'Ninety'
                            );

                            if ($total < 21) {
                                return $words[$total];
                            }

                            if ($total < 100) {
                                $tens = (string) floor($total / 10) * 10;
                                $remainder = $total % 10;
                                return $words[$tens] . ($remainder ? '-' . $words[$remainder] : '');
                            }

                            if ($total < 1000) {
                                $hundreds = floor($total / 100);
                                $remainder = $total % 100;
                                return $words[$hundreds] . ' Hundred' . ($remainder ? ' ' . numberToWords($remainder) : '');
                            }

                            if ($total < 1000000) {
                                $thousands = floor($total / 1000);
                                $remainder = $total % 1000;
                                return numberToWords($thousands) . ' Thousand' . ($remainder ? ' ' . numberToWords($remainder) : '');
                            }

                            if ($total < 1000000000) {
                                $millions = floor($total / 1000000);
                                $remainder = $total % 1000000;
                                return numberToWords($millions) . ' Million' . ($remainder ? ' ' . numberToWords($remainder) : '');
                            }

                            return 'total out of range';
                        }
                        ?>
                    </td>
                </tr>
                <tr>
                    <td colspan="2"></td>
                    <td colspan="2" style="text-align: center;">
                        Sadbhav General Hospital<br><br>
                    </td>
                </tr>
            </table>

            <script>
                function printTable() {
                    window.print();
                }
            </script>
        </body>

        </html>

    </center>
</body>

</html>