<?php
include 'connection.php';
$id_srno = $_GET['_id'];
$sql = "SELECT * FROM `discharge_summary` WHERE sno = $id_srno ";
$result = mysqli_query($con, $sql);
foreach ($result as $row) {
}
?>
<html>

<head>
    <title>
        Discharge Card
    </title>
    <link rel="icon" type="image/png" href="assets/Logo.png" style="width: 50px;">
    <style>
        th,
        td {
            border: 2px solid #ccc;
            border-radius: 5px;
            height: 50px;
            /* width:170px !important; */
            /* padding:none !important; */
        }

        span {
            font-size: 12px !important;
        }
        @media print{
            #btnExport{
                display:none;
            }
        }
    </style>
</head>

<body>
    <button class="btn btn-lg" type="button" style="height:40px;margin-top:10px; background-color:#006432; color:white ;border: solid #bb9042;" id="btnExport" value="Export" onclick="Export()"><i class="fa fa-download"></i> Download PDF</button>
    <center>
        <!-- <div class="container"> -->
        <div class="table-st">
            <table style="margin-top:1%; border:none;width:95%" class="first table" id="mytable" onclick="printTable()">
                <tr style="border: none;">
                    <td colspan="" style="border: none; text-align:left;">
                        <span>
                            <h2>Discharge Card
                                <hr>
                            </h2>
                        </span>
                    <td style="border: none; text-align:right;">
                        <span><b>ID:-</b></span>&emsp;<?php echo $row['sno']; ?>
                    </td>
                    </td>
                </tr>
                <!--  -->
                <!-- <td style="border:none;" colspan="3"></td> -->
                <tr>
                    <td id="color" style="background-color:#ccc;"><span><b>PATIENT NAME:</b></span></td>
                    <td colspan="5"><?php echo $row['name']; ?></td>
                </tr>
                <!--  -->
                <?php
                if (!empty($row['doa'])) {
                ?>
                    <tr>
                        <td id="color" style="background-color:#ccc;"> <span><b>DATE OF ADDMITION:</b></span></td>
                        <td colspan="5"><?php
                                        $date = new DateTime($row['doa']);
                                        $followup = $date->format("d-m-Y");
                                        echo $followup; ?>
                            &nbsp;
                            <?php
                            $toa = $row['toa'];
                            $toa_formatted = date("g:i A", strtotime($toa));
                            echo $toa_formatted; ?>
                        </td>
                    </tr>
                <?php
                }
                ?>
                <?php
                if (!empty($baby_row['date'])) {
                ?>
                    <tr>
                        <td id="color" style="background-color:#ccc;"><span><b>DATE OF OPERATION:</b></span></td>
                        <td colspan="5">
                            <?php
                            if (empty($baby_row['date'])) {
                                echo "";
                            } else {
                                $date = new DateTime($baby_row['date']);
                                $followup = $date->format("d-m-Y");
                                echo $followup;
                            } ?>
                            &nbsp;
                            <?php if (empty($baby_row['time'])) {
                                echo "";
                            } else {
                                $baby_time =  $baby_row['time'];
                                $b_time_formatted = date("g:i A", strtotime($baby_time));
                                echo $b_time_formatted;
                            } ?>
                        </td>
                    </tr>
                <?php
                }
                ?>

                <?php
                if (!empty($row['date'])) {
                ?>
                    <!--  -->
                    <tr>
                        <td id="color" style="background-color:#ccc;"><span><b>DATE OF DISCHARGE:</b></span></td>
                        <td colspan="5"><?php
                                        $date = new DateTime($row['date']);
                                        $followup = $date->format("d-m-Y");
                                        echo $followup; ?>
                            &nbsp;
                            <?php
                            $time = $row['time'];
                            $time_formatted = date("g:i A", strtotime($time));
                            echo $time_formatted; ?>
                        </td>
                    </tr>
                <?php
                }
                ?>
                <?php
                if (!empty($row['treating_dr'])) {
                ?>
                    <tr>
                        <td colspan="5"><span><b>Treating DR.:-</b></span><br><?php echo $row['treating_dr']; ?></td>
                    </tr>
                <?php
                }
                ?>
                <?php
                if (!empty($row['provisional_diagnosis'])) {
                ?>
                    <tr>
                        <td colspan="5"><span><b>PROVISIONAL DIAGNOSIS AT TIME OF ADMISSION:-</b></span><br><?php echo $row['provisional_diagnosis']; ?></td>
                    </tr>
                <?php
                }
                ?>
                <?php

                if (!empty($row['final_diagnosis'])) {
                ?>
                    <tr>
                        <td colspan="5"><span><b>FINAL DIAGNOSIS:-</b></span><br><?php echo $row['final_diagnosis']; ?></td>
                    </tr>
                <?php
                }
                ?>
                <?php

                if (!empty($row['clinical_history'])) {
                ?>
                    <tr>
                        <td colspan="5"><span><b>CLINICAL HISTORY & EXAMINATION:-</b></span><br><?php echo $row['clinical_history']; ?></td>
                    </tr>
                <?php
                }
                ?>
                <?php
                if (!empty($row['significant_past'])) {
                ?>
                    <tr>
                        <td colspan="5"><span><b>SIGNIFICANT PAST MEDICAL / SURGICAL / FAMILY HISTORY:-</b></span><br><?php echo $row['significant_past']; ?></td>
                    </tr>
                <?php
                }
                ?>
                <?php
                if (!empty($row['history_alcohlism'])) {
                ?>
                    <tr>
                        <td colspan="5"><span><b>HISTORY OF ALCOHLISM TOBACCO OR SUBSTANCE IF ANY:-</b></span><br><?php echo $row['history_alcohlism']; ?></td>
                    </tr>
                <?php
                }
                ?>
                <?php

                if (!empty($row['investigation'])) {
                ?>
                    <tr>
                        <td colspan="5"><span><b>INVESTIGATION-RODIOLOGY-BLOOD-BIOCHAMICAL:-</b></span><br><?php echo $row['investigation']; ?></td>
                    </tr>
                <?php
                }
                ?>
                <?php
                if (!empty($row['course'])) {
                ?>
                    <tr>
                        <td colspan="5"><span><b>COURSE DURING HOSPITAL STAY:-</b></span><br><?php echo $row['course']; ?></td>
                    </tr>
                <?php
                }
                ?>
                <?php
                if (!empty($row['opration'])) {
                ?>
                    <tr>
                        <td colspan="5"><span><b>OPERATION / PROCEDURE:-</b></span><br><?php echo $row['opration']; ?></td>
                    </tr>
                <?php
                }
                ?>
                <?php
                if (!empty($row['treatment'])) {
                ?>
                    <tr>
                        <td colspan="5"><span><b>TREATMENT GIVEN:-</b></span><br><?php echo $row['treatment']; ?></td>
                    </tr>
                <?php
                }
                ?>
                <?php
                if (!empty($row['condition_discharge'])) {
                ?>
                    <tr>
                        <td colspan="5"><span><b>CONDITION ON DISCHARGE:-</b></span><br><?php echo $row['condition_discharge']; ?></td>
                    </tr>
                <?php
                }
                ?>
                <?php
                if (!empty($row['treatment_discharge'])) {
                ?>
                    <tr>
                        <td colspan="5"><span><b>TREATMENT ON DISCHARGE:-</b></span><br><?php echo $row['treatment_discharge']; ?></td>
                    </tr>
                <?php
                }
                ?>
                <?php
                if (!empty($row['advice_discharge'])) {
                ?>
                    <tr>
                        <td colspan="5"><span><b>ADVICE ON DISCHARGE:-</b></span><br><?php echo $row['advice_discharge']; ?></td>
                    </tr>
                <?php
                }
                ?>
                <?php
                if (!empty($row['diet_advice'])) {
                ?>
                    <tr>
                        <td colspan="5"><span><b>DIET ADVICE:-</b></span><br><?php echo $row['diet_advice']; ?></td>
                    </tr>
                <?php
                }
                ?>
                <?php
                if (!empty($row['followup_date'])) {
                ?>
                    <tr>
                        <td colspan="5"><span><b>FOLLOW UP DATE:-</b></span><br>
                            <?php
                            // Format the date
                            $date = new DateTime($row['followup_date']);
                            $followup = $date->format("d-m-Y");
                            echo "ફરી બતાવવા માટે તારીખ : " . $followup;
                            ?>
                            &nbsp;
                            <?php
                            $f_time = $row['followup_time'];
                            $f_formatted = date("g:i A", strtotime($f_time));
                            if (date("a", strtotime($f_time)) == "am") {
                                echo "સવારે : $f_formatted વાગ્યે આવવું";
                            } else {
                                echo "રાત્રે : $f_formatted વાગ્યે આવવું";
                            } ?>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </table>

        </div>
        <!-- </div> -->
    </center>
</body>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.22/pdfmake.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/0.4.1/html2canvas.min.js"></script>
<script type="text/javascript">
    function Export() {
        html2canvas(document.getElementById('mytable'), {
            onrendered: function(canvas) {
                var data = canvas.toDataURL();
                var docDefinition = {
                    content: [{
                        image: data,
                        width: 500
                    }]
                };
                pdfMake.createPdf(docDefinition).download("Discharge Summary.pdf");
            }
        });
    }

    function printTable() {
        window.print();
    }
</script>

</html>