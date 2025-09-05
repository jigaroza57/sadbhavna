<?php
session_start();
include "connection.php";
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sadbhav General Hospital</title>
    <link rel="icon" type="image/png" href="assets/Logo.png" style="width: 50px;">
    <link href="assets/bootstrap/css/select2.min.css" rel="stylesheet">
    <script src="assets/bootstrap/js/select2.min.js"></script>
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
    <?php include 'nav.php'; ?>
    <!-- add patient section start     -->
    <div class="container" style="background-color: white;">
        <center>
            <div class="row mt-3">
                <h2 class="mt-3 title_fnt">Old Patient</h2>
            </div>
        </center>
        <form action="addpatient.php" method="post" class="mt-4">
            <div class="row">
                <div class="col-md-2">
                    <label for="no" class="form-label mt">S. No.</label>
                    <select id="sno" name="no" class="form-control form-control-sm" onchange="displayChildFields(this.value)">
                        <option value="">Select OLD Patient ID</option>
                        <?php
                        $sql = mysqli_query($con, "SELECT `sno` FROM `add_patient` WHERE `dlt`='0'");
                        while ($row = mysqli_fetch_array($sql)) {
                        ?>
                            <option value='<?php echo $row['sno']; ?>'>
                                <?php echo $row['sno']; ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label mt" for="form2Example1">Choose Department :</label>
                    <select class="form-control form-control-sm" id="dept_name" name="dept_name">
                        <option value="">Select Depratment</option>
                        <?php
                        $sql = mysqli_query($con, "SELECT * FROM `department` where dlt = '0'");
                        while ($row = mysqli_fetch_array($sql)) {
                        ?>
                            <option value='<?php echo $row['dept_name']; ?>'>
                                <?php echo $row['dept_name']; ?>
                            </option>
                        <?php } ?>
                    </select>
                    <!-- Textbox to display doctor name -->
                </div>
                <div class="col-md-2">
                    <label class="form-label mt" for="form2Example1">Dr. Name :</label>
                    <input type="text" class="form-control form-control-sm" id="dept_drname" name="dept_drname" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label mt" for="form2Example1">Select Date :</label>
                    <input type="date" name="date" class="form-control form-control-sm" value="<?php echo date("Y-m-d"); ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label mt" for="form2Example1">Select Time :</label>
                    <input type="time" name="time" class="form-control form-control-sm" value="<?php
                                                                                                date_default_timezone_set('Asia/Kolkata'); // Set timezone to IST
                                                                                                echo date('H:i'); ?>">
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <label class="form-label mt-3" for="form2Example1">Patient Name :</label>
                    <input type="text" name="pname" required class="form-control form-control-sm" placeholder="Enter Patient Name" />
                </div>
                <div class="col-md-2">
                    <label class="form-label mt-3" for="form2Example1">Husband / Father Name :</label>
                    <input type="text" name="lname" class="form-control form-control-sm" placeholder="Enter Name" /><br>
                </div>
                <div class="col-md-2">
                    <label class="mt-3" for="selectedDate">D.O.B :</label>
                    <input type="date" class="form-control form-control-sm" id="dob" name="dob" onchange="calculateAge()">
                    <!-- <input hidden type="text" class="form-control form-control-sm" id="age" name="age"> -->
                </div>
                <div class="col-md-2">
                    <label class="mt-3" for="selectedDate">Age :</label>
                    <input type="text" class="form-control form-control-sm" id="age" name="age" placeholder="Enter Age" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label mt-3" for="form2Example2">Gender :</label><br>
                    <select name="gender" class="form-control form-control-sm">
                        <!-- <option value="">Select Gender</option> -->
                        <option value="male">Male</option>
                        <option value="female">Female</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label mt-" for="form2Example1">Whatsapp No :</label>
                    <input type="text" name="wno" maxlength="10" required class="form-control form-control-sm" placeholder="Enter Whatsapp No" />
                </div>
                <div class="col-md-3">
                    <label class="form-label mt-" for="form2Example1">Other No :</label>
                    <input type="text" name="ono" maxlength="10" class="form-control form-control-sm" placeholder="Enter Other No" />
                </div>
                <div class="col-md-3">
                    <label class="form-label mt-" for="form2Example1">Height(cm) :</label>
                    <input type="text" name="height" class="form-control form-control-sm" placeholder="Enter Height" />

                </div>
                <div class="col-md-3">
                    <label class="form-label mt-" for="form2Example1">Weight(kg) :</label>
                    <input type="text" name="weight" class="form-control form-control-sm" placeholder="Enter Weight" />
                </div>

            </div>
            <div class="row mt-3">
                <div class="col-md-3">
                    <label class="form-label mt-" for="form2Example1">Temperature :</label>
                    <input type="text" id="temp" name="temp" class="form-control form-control-sm" placeholder="Enter Temperature" />
                </div>
                <div class="col-md-3">
                    <label class="form-label mt-" for="form2Example1">Pulse :</label>
                    <input type="text" id="pulse" name="pulse" class="form-control form-control-sm" placeholder="Enter Pulse" />
                </div>
                <div class="col-md-2">
                    <label class="form-label mt-" for="form2Example1">RR :</label>
                    <input type="text" id="rr" name="rr" class="form-control form-control-sm" placeholder="Enter RR" />

                </div>
                <div class="col-md-2">
                    <label class="form-label mt-" for="form2Example1">BP :</label>
                    <input type="text" name="bp" id="bp" class="form-control form-control-sm" placeholder="Enter BP" />
                </div>
                <div class="col-md-2">
                    <label class="form-label mt-" for="form2Example1">SPO2 :</label>
                    <input type="text" name="spo2" id="spo2" class="form-control form-control-sm" placeholder="Enter SPO2" />
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-3">
                    <label class="form-label mt" for="form2Example1">Refering Dr</label>
                    <input type="text" name="ref_dr" class="form-control form-control-sm" placeholder="Enter Refering Doctor Name" />
                </div>
                <div class="col-md-3">
                    <label for="case_type_main" class="form-label">Case Type</label>
                    <select id="case_type_main" name="case_type" class="form-control form-control-sm">
                        <!-- <option value="">Select Case Type</option> -->
                        <option value="New Case">New Case</option>
                        <option value="Old Case">Old Case</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="fees" class="form-label">Fees</label>
                    <div id="div_fees">
                        <input type="number" class="form-control form-control-sm" aria-label="fees" name="fees" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label mt" for="form2Example1">Status :</label>
                    <select name="status" class="form-control form-control-sm">
                        <option value="ARRIVED">ARRIVED</option>
                        <option value="BOOKED">BOOKED</option>
                        <option value="SEEN">SEEN</option>
                        <option value="CANCELLED">CANCELLED</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <label for="exampleFormControlTextarea1" class="form-label mt-3">Full Address :</label>
                    <textarea class="form-control" name="address" rows="2" placeholder="Enter Full Address"></textarea>
                </div>
            </div>
            <br>
            <div class="row">
                <center>
                    <button style="position: relative; width: 290px; background-color:#546E93; color:white ;border: solid #bb9042; font-size:15px" type="submit" name="submit" class="btn btn-primary btn-sm "><b>Add
                            Patient / Appointment</b></button>
                </center>
            </div><br>
        </form>
    </div>
    </div>
    </div>
    </div>
    <?php include 'footer.php'; ?>
    </div>
    <script>
        $(document).ready(function() {
            $('#sno').select2();
        });
    </script>
    <script>
        function displayChildFields(sno) {
            if (sno === "") {
                // Clear all fields if no patient is selected
                document.getElementById("dept_name")[0].value = "";
                document.getElementById("dept_drname")[0].value = "";
                document.getElementsByName("pname")[0].value = "";
                document.getElementsByName("lname")[0].value = "";
                document.getElementsByName("dob")[0].value = "";
                document.getElementsByName("age")[0].value = "";
                document.getElementsByName("wno")[0].value = "";
                document.getElementsByName("ono")[0].value = "";
                document.getElementsByName("height")[0].value = "";
                document.getElementsByName("weight")[0].value = "";
                document.getElementsByName("ref_dr")[0].value = "";
                document.getElementsByName("address")[0].value = "";
                document.getElementsByName("time")[0].value = "";
                document.getElementsByName("fees")[0].value = "";
                document.getElementsByName("status")[0].value = "";
                document.getElementsByName("case_type")[0].value = "";
                document.getElementsByName("gender")[0].value = "";
                document.getElementsByName("temp")[0].value = "";
                document.getElementsByName("pulse")[0].value = "";
                document.getElementsByName("rr")[0].value = "";
                document.getElementsByName("bp")[0].value = "";
                document.getElementsByName("spo2")[0].value = "";
                return;
            }

            // AJAX request to fetch patient details
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "fetch_patient_details.php?sno=" + sno, true);
            xhr.onload = function() {
                if (this.status === 200) {
                    var patient = JSON.parse(this.responseText);
                    document.getElementById("dept_name").value = patient.dept_name;
                    document.getElementById("dept_drname").value = patient.dr;
                    document.getElementsByName("pname")[0].value = patient.name;
                    document.getElementsByName("lname")[0].value = patient.last_name;
                    document.getElementsByName("dob")[0].value = patient.dob;
                    document.getElementsByName("age")[0].value = patient.age;
                    document.getElementsByName("wno")[0].value = patient.wno;
                    document.getElementsByName("ono")[0].value = patient.ono;
                    document.getElementsByName("height")[0].value = patient.height;
                    document.getElementsByName("weight")[0].value = patient.weight;
                    document.getElementsByName("ref_dr")[0].value = patient.ref;
                    document.getElementsByName("time")[0].value = patient.time;
                    document.getElementsByName("fees")[0].value = patient.fees;
                    document.getElementsByName("status")[0].value = patient.status;
                    document.getElementsByName("address")[0].value = patient.address;
                    document.getElementsByName("case_type")[0].value = patient.case_type;
                    document.getElementsByName("gender")[0].value = patient.gender;
                    document.getElementsByName("temp")[0].value = patient.temprature;
                    document.getElementsByName("pulse")[0].value = patient.pulse;
                    document.getElementsByName("rr")[0].value = patient.rr;
                    document.getElementsByName("bp")[0].value = patient.bp;
                    document.getElementsByName("spo2")[0].value = patient.spo2;
                }
            };
            xhr.send();
        }

        function calculateAge() {
            // Get the selected date value from the user
            const selectedDateInput = document.getElementById("dob").value;

            if (selectedDateInput) {
                // Create a Date object from the selected date input
                const selectedDate = new Date(selectedDateInput);

                // Calculate the age in years (difference between selected date and current date)
                const currentDate = new Date();
                const ageInMilliseconds = currentDate - selectedDate;
                const ageInYears = ageInMilliseconds / (365.25 * 24 * 60 * 60 * 1000); // 365.25 days per year to account for leap years

                // Display the rounded age in years
                document.getElementById("age").value = Math.floor(ageInYears);
            } else {
                // Handle empty input or invalid date
                document.getElementById("age").value = "";
            }
        }

        // Automatically calculate age on page load if dob is pre-filled
        window.onload = function() {
            calculateAge();
        };


        $(document).ready(function() {
            $('#dept_name').change(function() {
                var selectedDept = $(this).val(); // Get the selected department name
                $.ajax({
                    url: 'getdept_drname.php',
                    type: 'POST',
                    data: {
                        dept_name: selectedDept // Send the selected department
                    },
                    success: function(response) {
                        $('#dept_drname').val(response); // Set the response in the textbox
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error: " + status + " - " + error);
                    }
                });
            });
        });
    </script>
</body>

</html>