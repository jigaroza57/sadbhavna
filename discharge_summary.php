<?php
session_start();
include 'nav.php';
include 'connection.php';

$id_srno = $_GET['_id'];
$sql = "SELECT * FROM `add_patient` WHERE sno = '$id_srno'";
$result = mysqli_query($con, $sql);

foreach ($result as $row) {}

$admit = "SELECT * FROM `admit_patient` WHERE sno = '$id_srno' ";
$res = mysqli_query($con, $admit);
foreach ($res as $ad_row) {}

$date = date('Y-m-d');
date_default_timezone_set('Asia/Kolkata'); // Set timezone to IST
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sadbhav General Hospital</title>
    <link rel="icon" type="image/png" href="assets/Logo.png" style="width: 50px;">
    <!-- Summernote CSS -->
    <link href="assets/bootstrap/css/summernote-bs4.css" rel="stylesheet">
    <!-- Summernote JS -->
    <script src="assets/bootstrap/js/summernote-bs4.min.js"></script>

    <link href="assets/bootstrap/css/select2.min.css" rel="stylesheet">
    <script src="assets/bootstrap/js/select2.min.js"></script>

    <style>
        .dropdown-menu {
            max-height: 150px;
            /* Set the maximum height for the dropdown menu */
            overflow-y: auto;
            /* Enable vertical scroll if content exceeds the max height */
        }

        .custom-dropdown {
            position: relative;
            width: 100%;
        }

        .custom-dropdown input {
            width: 100%;
            box-sizing: border-box;
            cursor: pointer;
        }

        .dropdown-list {
            display: none;
            position: absolute;
            width: 90%;
            margin: 0;
            padding: 0;
            z-index: 1;
            border: 1px solid #ccc;
            background: #fff;
            list-style: none;
        }

        .dropdown-list li {
            padding: 8px 12px;
            cursor: pointer;
        }

        .dropdown-list {
            max-height: 200px;
            /* Set the maximum height for the dropdown list */
            overflow-y: auto;
            /* Add a vertical scrollbar when necessary */
        }
    </style>
</head>

<body>

    <br>
    <div class="container" style="background-color: white;padding:20px;">
        <form action="discharge_data.php" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label mt" for="form2Example1"><b>Select ID:</b></label><br>
                    <input type="text" id="sno" name="sno" class="form-control form-control-sm " readonly value="<?php echo $row['sno']; ?>" />
                </div>
                <div class="col-md-3" id="div_dr">
                    <label class="form-label mt" for="form2Example1"><b> Dr name :</b></label>
                    <input type="text" id="dr" name="dr" class="form-control form-control-sm " readonly  value="<?php echo $row['dr']; ?>" placeholder="Doctor Name" />
                </div>
                <div class="col-md-3" id="div_name">
                    <label class="form-label" for="form2Example1"><b>Patient Name :</b></label>
                    <input type="text" id="pname" name="pname" class="form-control form-control-sm" value="<?php echo $row['name']; ?>" placeholder="Patient Name" />
                </div>
                <div class="col-md-3" id="div_age">
                    <label class="form-label " for="form2Example1"><b> Age :</b></label>
                    <input type="number" id="age" name="age" class="form-control form-control-sm" value="<?php echo $row['age']; ?>" placeholder="Age" />
                </div>

            </div>
            <br>
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label " for="form2Example1"><b>Admitted Date:</b></label>
                    <input type="date" class="form-control form-control-sm" id="doa" value="<?php echo $ad_row['date']; ?>" name="doa">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="form2Example1"><b>Admitted Time :</b></label>
                    <input type="time" class="form-control form-control-sm" id="toa" value="<?php echo $ad_row['time']; ?>" name="toa">
                </div>
                <div class="col-md-3">
                    <label class="form-label " for="form2Example1"><b>Discharge Date :</b></label>
                    <input type="date" class="form-control form-control-sm" id="date" name="date" value="<?php echo $date; ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="form2Example1"><b>Discharge Time :</b></label>
                    <input type="time" class="form-control form-control-sm" id="time" name="time" value="<?php echo date('H:i'); ?>">
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Provisional Diagnosis At Time Of Admission:</b></label>
                    <textarea name="pro_diagnosis" id="pro_diagnosis" data-ui-jp="summernote" data-ui-options="{height: 170,
                        toolbar: [
                            ['style', ['bold', 'italic', 'underline', 'clear']],
                            ['color', ['color']],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['height', ['height']]
                        ]}"></textarea>

                </div>
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Final Diagnosis:</b></label>

                    <textarea name="final_diagnosis" id="final_diagnosis" data-ui-jp="summernote" data-ui-options="{height: 170,
                    toolbar: [
                        ['style', ['bold', 'italic', 'underline', 'clear']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['height', ['height']]
                    ]}"></textarea>

                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Clinical History & Examination:</b></label>
                    <textarea name="clinical_history" id="clinical_history" data-ui-jp="summernote" data-ui-options="{height: 170,
                        toolbar: [
                            ['style', ['bold', 'italic', 'underline', 'clear']],
                            ['color', ['color']],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['height', ['height']]
                        ]}"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Significant Past Medical / Surgical / Family History:</b></label>
                    <textarea name="significant_past" id="significant_past" data-ui-jp="summernote" data-ui-options="{height: 170,
                        toolbar: [
                            ['style', ['bold', 'italic', 'underline', 'clear']],
                            ['color', ['color']],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['height', ['height']]
                        ]}"></textarea>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>History Of Alcohlism Tobacco OR Substance If Any:</b></label>
                    <textarea name="history_alcohlism" id="history_alcohlism" data-ui-jp="summernote" data-ui-options="{height: 170,
                            toolbar: [
                                ['style', ['bold', 'italic', 'underline', 'clear']],
                                ['color', ['color']],
                                ['para', ['ul', 'ol', 'paragraph']],
                                ['height', ['height']]
                            ]}"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Investigation-Rodiology-Blood-Biochamical:</b></label>
                    <textarea name="investigation" id="investigation" data-ui-jp="summernote" data-ui-options="{height: 170,
                        toolbar: [
                            ['style', ['bold', 'italic', 'underline', 'clear']],
                            ['color', ['color']],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['height', ['height']]
                        ]}"></textarea>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Course During Hospital Stay:</b></label>
                    <textarea name="course" id="course" data-ui-jp="summernote" data-ui-options="{height: 170,
                            toolbar: [
                                ['style', ['bold', 'italic', 'underline', 'clear']],
                                ['color', ['color']],
                                ['para', ['ul', 'ol', 'paragraph']],
                                ['height', ['height']]
                            ]}"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Opration / Procedure:</b></label>
                    <textarea name="operation" id="operation" data-ui-jp="summernote" data-ui-options="{height: 170,
                            toolbar: [
                                ['style', ['bold', 'italic', 'underline', 'clear']],
                                ['color', ['color']],
                                ['para', ['ul', 'ol', 'paragraph']],
                                ['height', ['height']]
                            ]}"></textarea>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Treatment Given:</b></label>
                    <textarea name="treatment" id="treatment" data-ui-jp="summernote" data-ui-options="{height: 170,
                        toolbar: [
                            ['style', ['bold', 'italic', 'underline', 'clear']],
                            ['color', ['color']],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['height', ['height']]
                        ]}"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Treatment On Discharge:</b></label>

                    <textarea name="treatment_discharge" id="treatment_discharge" data-ui-jp="summernote" data-ui-options="{height: 170,
                        toolbar: [
                            ['style', ['bold', 'italic', 'underline', 'clear']],
                            ['color', ['color']],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['height', ['height']]
                        ]}"></textarea>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Condition On Discharge:</b></label>


                    <textarea name="condition" id="condition" data-ui-jp="summernote" data-ui-options="{height: 170,
                        toolbar: [
                            ['style', ['bold', 'italic', 'underline', 'clear']],
                            ['color', ['color']],
                            ['para', ['ul', 'ol', 'paragraph']],
                            ['height', ['height']]
                        ]}"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Advice On Discharge:</b></label>

                    <textarea name="advice" id="advice" data-ui-jp="summernote" data-ui-options="{height: 170,
                            toolbar: [
                                ['style', ['bold', 'italic', 'underline', 'clear']],
                                ['color', ['color']],
                                ['para', ['ul', 'ol', 'paragraph']],
                                ['height', ['height']]
                            ]}"></textarea>
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Diet Advice:</b></label>
                    <textarea name="diet" id="diet" data-ui-jp="summernote" data-ui-options="{height: 170,
                            toolbar: [
                                ['style', ['bold', 'italic', 'underline', 'clear']],
                                ['color', ['color']],
                                ['para', ['ul', 'ol', 'paragraph']],
                                ['height', ['height']]
                             ]}"></textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Treating DR:</b></label>
                    <textarea name="tre_dr"  data-ui-jp="summernote" data-ui-options="{height: 170,
                            toolbar: [
                                ['style', ['bold', 'italic', 'underline', 'clear']],
                                ['color', ['color']],
                                ['para', ['ul', 'ol', 'paragraph']],
                                ['height', ['height']]
                             ]}"></textarea>
                </div>
            </div>
            <div class="mt-4">
                <b>Next Visit</b> &nbsp;&nbsp;
                <input type="number" id="numberInput" name="numberInput" placeholder="Enter Days" style="width: 100px; height: 40px;">
                <div class="btn-group" role="group" aria-label="Basic radio toggle button group" style="width: 30px;">
                    <!-- <label style="background-color:#546E93; color:white ;border: solid #bb9042;" class="btn btn-primary" for="btnradio1">Days</label> -->
                    <i class="ml-2"><b>OR</b></i>
                    <input class="form-control-sm ml-2" type="date" id="resultInput" name="resultInput" style="height: 30px;">
                </div>
                <div style="float:right;" class="col-md-3">
                    <b>
                        FollowUp Time
                    </b>
                    <input id="followup_time" name="followup_time" class="form-control-sm" type="time" value="<?php echo date('H:i'); ?>">
                </div>

            </div>
            <br>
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
            $('textarea[data-ui-jp="summernote"]').summernote({
                height: 170,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline', 'clear']],
                    ['color', ['color']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['height', ['height']]
                ]
            });
        });
    </script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const numberInput = document.getElementById("numberInput");
            const resultInput = document.getElementById("resultInput");
            numberInput.addEventListener("input", function() {
                const number = parseInt(numberInput.value, 10);
                if (!isNaN(number)) {
                    const currentDate = new Date();
                    let newDate = new Date(currentDate.getTime() + number * 24 * 60 * 60 * 1000); // Add days in milliseconds

                   
                    const formattedDate = newDate.toISOString().split("T")[0]; // Get YYYY-MM-DD format
                    resultInput.value = formattedDate;
                } else {
                    resultInput.value = ""; // Clear the result if the input is not a valid number
                }
            });
        });
    </script>
</body>

</html>