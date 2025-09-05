<?php
session_start();
include 'nav.php';
include 'connection.php';
$sno = $_GET['_id'];
$sql = "SELECT * FROM `discharge_summary` WHERE sno = '$sno'";
$result = mysqli_query($con, $sql);
foreach ($result as $row) {
    $date = $row['date'];
    // Convert the date to Y-m-d format
    $formattedDate = date('Y-m-d', strtotime($date));
    $d = $row['doa'];
    // Convert the date to Y-m-d format
    $formatted = date('Y-m-d', strtotime($d));
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Discharge Summary</title>

    <link href="assets/bootstrap/css/select2.min.css" rel="stylesheet">
    <script src="assets/bootstrap/js/select2.min.js"></script>


    <!-- Summernote CSS -->
    <link href="assets/bootstrap/css/summernote-bs4.min.css" rel="stylesheet">
    <link href="assets/bootstrap/css/summernote-bs4.css" rel="stylesheet">

    <!-- Summernote JS -->
    <script src="assets/bootstrap/js/summernote-bs4.min.js"></script>


    <style>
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

        .dropdown-list2 {
            display: none;
            position: absolute;
            width: 95%;
            margin: 0;
            padding: 0;
            z-index: 1;
            border: 1px solid #ccc;
            background: #fff;
            list-style: none;
        }

        .dropdown-list2 li {
            padding: 8px 12px;
            cursor: pointer;
        }

        .dropdown-list2 {
            max-height: 200px;
            /* Set the maximum height for the dropdown list */
            overflow-y: auto;
            /* Add a vertical scrollbar when necessary */
        }

        .dropdown-list3 {
            display: none;
            position: absolute;
            width: 95%;
            margin: 0;
            padding: 0;
            z-index: 1;
            border: 1px solid #ccc;
            background: #fff;
            list-style: none;
        }

        .dropdown-list3 li {
            padding: 8px 12px;
            cursor: pointer;
        }

        .dropdown-list3 {
            max-height: 200px;
            /* Set the maximum height for the dropdown list */
            overflow-y: auto;
            /* Add a vertical scrollbar when necessary */
        }

        .dropdown-list4 {
            display: none;
            position: absolute;
            width: 95%;
            margin: 0;
            padding: 0;
            z-index: 1;
            border: 1px solid #ccc;
            background: #fff;
            list-style: none;
        }

        .dropdown-list4 li {
            padding: 8px 12px;
            cursor: pointer;
        }

        .dropdown-list4 {
            max-height: 200px;
            /* Set the maximum height for the dropdown list */
            overflow-y: auto;
            /* Add a vertical scrollbar when necessary */
        }

        .dropdown-list5 {
            display: none;
            position: absolute;
            width: 95%;
            margin: 0;
            padding: 0;
            z-index: 1;
            border: 1px solid #ccc;
            background: #fff;
            list-style: none;
        }

        .dropdown-list5 li {
            padding: 8px 12px;
            cursor: pointer;
        }

        .dropdown-list5 {
            max-height: 200px;
            /* Set the maximum height for the dropdown list */
            overflow-y: auto;
            /* Add a vertical scrollbar when necessary */
        }

        .dropdown-list6 {
            display: none;
            position: absolute;
            width: 95%;
            margin: 0;
            padding: 0;
            z-index: 1;
            border: 1px solid #ccc;
            background: #fff;
            list-style: none;
        }

        .dropdown-list6 li {
            padding: 8px 12px;
            cursor: pointer;
        }

        .dropdown-list6 {
            max-height: 200px;
            /* Set the maximum height for the dropdown list */
            overflow-y: auto;
            /* Add a vertical scrollbar when necessary */
        }

        .dropdown-list7 {
            display: none;
            position: absolute;
            width: 95%;
            margin: 0;
            padding: 0;
            z-index: 1;
            border: 1px solid #ccc;
            background: #fff;
            list-style: none;
        }

        .dropdown-list7 li {
            padding: 8px 12px;
            cursor: pointer;
        }

        .dropdown-list7 {
            max-height: 200px;
            /* Set the maximum height for the dropdown list */
            overflow-y: auto;
            /* Add a vertical scrollbar when necessary */
        }

        .dropdown-list99 {
            display: none;
            position: absolute;
            width: 95%;
            margin: 0;
            padding: 0;
            z-index: 1;
            border: 1px solid #ccc;
            background: #fff;
            list-style: none;
        }

        .dropdown-list99 li {
            padding: 8px 12px;
            cursor: pointer;
        }

        .dropdown-list99 {
            max-height: 200px;
            /* Set the maximum height for the dropdown list */
            overflow-y: auto;
            /* Add a vertical scrollbar when necessary */
        }

        .dropdown-list_new1 {
            display: none;
            position: absolute;
            width: 95%;
            margin: 0;
            padding: 0;
            z-index: 1;
            border: 1px solid #ccc;
            background: #fff;
            list-style: none;
        }

        .dropdown-list_new1 li {
            padding: 8px 12px;
            cursor: pointer;
        }

        .dropdown-list_new1 {
            max-height: 200px;
            /* Set the maximum height for the dropdown list */
            overflow-y: auto;
            /* Add a vertical scrollbar when necessary */
        }

        .dropdown-list_new2 {
            display: none;
            position: absolute;
            width: 95%;
            margin: 0;
            padding: 0;
            z-index: 1;
            border: 1px solid #ccc;
            background: #fff;
            list-style: none;
        }

        .dropdown-list_new2 li {
            padding: 8px 12px;
            cursor: pointer;
        }

        .dropdown-list_new2 {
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

        <form action="edit_discharge_data.php" method="post" enctype="multipart/form-data">
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label mt" for="form2Example1"><b>Select ID:</b></label><br>
                    <input type="text" id="sno" name="sno" class="form-control form-control-sm"
                        value="<?php echo $row['sno'] ?>" readonly />
                </div>
                <div class="col-md-3" id="div_dr">
                    <label class="form-label mt" for="form2Example1"><b> Dr name :</b></label>
                    <input type="text" id="dr" name="dr" class="form-control form-control-sm"
                        value="<?php echo $row['dr_name'] ?>" />
                </div>
                <div class="col-md-3" id="div_name">
                    <label class="form-label" for="form2Example1"><b>Patient Name :</b></label>
                    <input type="text" id="pname" name="pname" class="form-control form-control-sm"
                        value="<?php echo $row['name'] ?>" />
                </div>
                <div class="col-md-3" id="div_age">
                    <label class="form-label " for="form2Example1"><b> Age :</b></label>
                    <input type="number" id="age" name="age" class="form-control form-control-sm"
                        value="<?php echo $row['age'] ?>" />
                </div>

            </div>
            <br>
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label " for="form2Example1"><b>D.O.A :</b></label>
                    <input type="date" class="form-control form-control-sm" id="doa" name="doa"
                        value="<?php echo $formatted ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="form2Example1"><b>T.O.A :</b></label>
                    <input type="time" class="form-control form-control-sm" id="toa" name="toa"
                        value="<?php echo $row['toa'] ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label " for="form2Example1"><b>Discharge Date :</b></label>
                    <input type="date" class="form-control form-control-sm" id="date_discharge" name="date_discharge"
                        value="<?php echo $formattedDate; ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="form2Example1"><b>Discharge Time :</b></label>
                    <input type="time" class="form-control form-control-sm" id="discharge_time" name="discharge_time"
                        value="<?php echo $row['time'] ?>">
                </div>
            </div>
            <br>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Provisional Diagnosis At Time Of
                            Admission:</b></label>
                    <textarea name="pro_diagnosis" id="pro_diagnosis" data-ui-jp="summernote" data-ui-options="{height: 170,
                                        toolbar: [
                                             ['style', ['bold', 'italic', 'underline', 'clear']],
                                             ['color', ['color']],
                                             ['para', ['ul', 'ol', 'paragraph']],
                                             ['height', ['height']]
                                             ]}">
                                             <?php echo $row['provisional_diagnosis'] ?>
                    </textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Final Diagnosis:</b></label>
                    <textarea name="final_diagnosis" id="final_diagnosis" data-ui-jp="summernote" data-ui-options="{height: 170,
                                        toolbar: [
                                             ['style', ['bold', 'italic', 'underline', 'clear']],
                                             ['color', ['color']],
                                             ['para', ['ul', 'ol', 'paragraph']],
                                             ['height', ['height']]
                                             ]}">
                                             <?php echo $row['final_diagnosis'] ?> 
                    </textarea>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Clinical History & Examination:</b></label>
                    <textarea name="clinical_history" id="clinical_history" data-ui-jp="summernote" data-ui-options="{height: 170,
                                        toolbar: [
                                             ['style', ['bold', 'italic', 'underline', 'clear']],
                                             ['color', ['color']],
                                             ['para', ['ul', 'ol', 'paragraph']],
                                             ['height', ['height']]
                                             ]}">
                                             <?php echo $row['clinical_history'] ?>
                    </textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Significant Past Medical / Surgical / Family
                            History:</b></label>
                    <textarea name="significant_past" id="significant_past" data-ui-jp="summernote" data-ui-options="{height: 170,
                                        toolbar: [
                                             ['style', ['bold', 'italic', 'underline', 'clear']],
                                             ['color', ['color']],
                                             ['para', ['ul', 'ol', 'paragraph']],
                                             ['height', ['height']]
                                             ]}">
                                             <?php echo $row['significant_past'] ?>

                    </textarea>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>History Of Alcohlism Tobacco OR Substance If
                            Any:</b></label>
                    <textarea name="history_alcohlism" id="history_alcohlism" data-ui-jp="summernote" data-ui-options="{height: 170,
                                        toolbar: [
                                             ['style', ['bold', 'italic', 'underline', 'clear']],
                                             ['color', ['color']],
                                             ['para', ['ul', 'ol', 'paragraph']],
                                             ['height', ['height']]
                                             ]}">
                                             <?php echo $row['history_alcohlism'] ?>

                    </textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label"
                        for="form2Example1"><b>Investigation-Rodiology-Blood-Biochamical:</b></label>
                    <textarea name="investigation" id="investigation" data-ui-jp="summernote" data-ui-options="{height: 170,
                                        toolbar: [
                                             ['style', ['bold', 'italic', 'underline', 'clear']],
                                             ['color', ['color']],
                                             ['para', ['ul', 'ol', 'paragraph']],
                                             ['height', ['height']]
                                             ]}">
                                             <?php echo $row['investigation'] ?>

                    </textarea>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Course During Hospital Stay:</b></label>
                    <textarea name="course" id="course" data-ui-jp="summernote" data-ui-options="{height: 170,
                                        toolbar: [
                                             ['style', ['bold', 'italic', 'underline', 'clear']],
                                             ['color', ['color']],
                                             ['para', ['ul', 'ol', 'paragraph']],
                                             ['height', ['height']]
                                             ]}">
                                             <?php echo $row['course'] ?>

                    </textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Opration / Procedure:</b></label>
                    <textarea name="opration" id="opration" data-ui-jp="summernote" data-ui-options="{height: 170,
                                        toolbar: [
                                             ['style', ['bold', 'italic', 'underline', 'clear']],
                                             ['color', ['color']],
                                             ['para', ['ul', 'ol', 'paragraph']],
                                             ['height', ['height']]
                                             ]}">
                                             <?php echo $row['opration'] ?>

                    </textarea>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Treatment Given:</b></label>
                    <textarea name="treatment" id="treatment" data-ui-jp="summernote" data-ui-options="{height: 170,
                                        toolbar: [
                                             ['style', ['bold', 'italic', 'underline', 'clear']],
                                             ['color', ['color']],
                                             ['para', ['ul', 'ol', 'paragraph']],
                                             ['height', ['height']]
                                             ]}">
                                             <?php echo $row['treatment'] ?>

                    </textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Treatment On Discharge:</b></label>
                    <textarea name="treatment_discharge" id="treatment_discharge" data-ui-jp="summernote"
                        data-ui-options="{height: 170,
                                        toolbar: [
                                             ['style', ['bold', 'italic', 'underline', 'clear']],
                                             ['color', ['color']],
                                             ['para', ['ul', 'ol', 'paragraph']],
                                             ['height', ['height']]
                                             ]}">
                                             <?php echo $row['treatment_discharge'] ?>

                    </textarea>
                </div>
            </div>
            <div class="row">
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Condition On Discharge:</b></label>
                    <textarea name="condition" id="condition" data-ui-jp="summernote" data-ui-options="{height: 170,
                                        toolbar: [
                                             ['style', ['bold', 'italic', 'underline', 'clear']],
                                             ['color', ['color']],
                                             ['para', ['ul', 'ol', 'paragraph']],
                                             ['height', ['height']]
                                             ]}">
                                             <?php echo $row['condition_discharge'] ?>

                    </textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Advice On Discharge:</b></label>
                    <textarea name="advice" id="advice" data-ui-jp="summernote" data-ui-options="{height: 170,
                                        toolbar: [
                                             ['style', ['bold', 'italic', 'underline', 'clear']],
                                             ['color', ['color']],
                                             ['para', ['ul', 'ol', 'paragraph']],
                                             ['height', ['height']]
                                             ]}">
                                             <?php echo $row['advice_discharge'] ?>

                    </textarea>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Diet Advice:</b></label>
                    <textarea name="diet" id="diet" data-ui-jp="summernote" data-ui-options="{height: 170,
                                        toolbar: [
                                             ['style', ['bold', 'italic', 'underline', 'clear']],
                                             ['color', ['color']],
                                             ['para', ['ul', 'ol', 'paragraph']],
                                             ['height', ['height']]
                                             ]}">
                                             <?php echo $row['diet_advice'] ?>

                    </textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="form2Example1"><b>Treating DR:</b></label>
                    <textarea name="tre_dr" data-ui-jp="summernote" data-ui-options="{height: 170,
                            toolbar: [
                                ['style', ['bold', 'italic', 'underline', 'clear']],
                                ['color', ['color']],
                                ['para', ['ul', 'ol', 'paragraph']],
                                ['height', ['height']]
                             ]}">
                             <?php echo $row['treating_dr'] ?>
                            </textarea>
                </div>
            </div>
            <div class="mt-4">
                <b>Next Visit</b> &nbsp;&nbsp;
                <input type="number" id="numberInput" name="numberInput" placeholder="Enter Days"
                    style="width: 100px; height: 40px;">
                <div class="btn-group" role="group" aria-label="Basic radio toggle button group" style="width: 30px;">
                    <!-- <label style="background-color:#546E93; color:white ;border: solid #bb9042;" class="btn btn-primary" for="btnradio1">Days</label> -->
                    <i class="ml-2"><b>OR</b></i>
                    <input class="form-control-sm ml-2" type="date" id="resultInput" name="resultInput"
                        style="height: 30px;" value="<?php echo $row['followup_date'] ?>">
                </div>
                <div style="float:right;" class="col-md-3">
                    <b>
                        Time
                    </b>
                    <input id="followup_time" name="followup_time" style="margin-top:10px;" class="form-control-sm"
                        type="time" value="<?php echo $row['followup_time'] ?>">
                </div>
            </div>
            <br>
            <br>
            <div class="row">
                <div class="col-md-10"></div>
                <div class="col-md-2">
                    <!-- <center> -->
                    <button
                        style="float:right;background-color:#546e93;color:white;border:2px solid #B08C4A; width:100px;"
                        type="submit" class="mt-3 btn btn-lg">Save</button>
                    <!-- </center> -->
                </div>
            </div>
        </form>

    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const numberInput = document.getElementById("numberInput");
            const resultInput = document.getElementById("resultInput");
            numberInput.addEventListener("input", function() {
                const number = parseInt(numberInput.value, 10);
                if (!isNaN(number)) {
                    const currentDate = new Date();
                    let newDate = new Date(currentDate.getTime() + number * 24 * 60 * 60 *
                        1000); // Add days in milliseconds

                    // Check if the newDate is a Sunday, Wednesday, or Friday (days 0, 3, and 5 in JavaScript)
                    while ([0].includes(newDate.getDay())) {
                        newDate = new Date(newDate.getTime() + 24 * 60 * 60 * 1000); // Move to the next day
                    }
                    const formattedDate = newDate.toISOString().split("T")[0]; // Get YYYY-MM-DD format
                    resultInput.value = formattedDate;
                } else {
                    resultInput.value = ""; // Clear the result if the input is not a valid number
                }
            });
        });
    </script>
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
</body>

</html>