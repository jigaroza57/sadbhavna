<?php
session_start();
include 'nav.php';
include 'connection.php';
$id_srno = $_GET['_id'];
$sql2 = "SELECT * FROM `add_patient` WHERE id = '$id_srno'";
$result2 = mysqli_query($con, $sql2);
foreach ($result2 as $row2) {
}
?>
<html>

<head>
    <style>
        .custom-dropdown {
            position: relative;
            width: 100%;
        }

        .dropdown-list {
            display: none;
            position: absolute;
            background-color: #fff;
            max-height: 200px;
            width: 100%;
            border: 1px solid #ddd;
            overflow-y: auto;
            z-index: 1000;
        }

        .dropdown-item {
            padding: 10px;
            cursor: pointer;
        }

        .dropdown-item:hover {
            background-color: #f1f1f1;
        }

        input:focus {
            outline: none;
            border-color: #007bff;
        }

        .custom-dropdown1 {
            position: relative;
            width: 100%;
        }

        .dropdown-list1 {
            display: none;
            position: absolute;
            background-color: #fff;
            width: 100%;
            border: 1px solid #ddd;
            z-index: 1000;
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        .dropdown-item1 {
            padding: 10px;
            cursor: pointer;
        }

        .dropdown-item1:hover {
            background-color: #f1f1f1;
        }

        .custom-dropdown2 {
            position: relative;
            width: 100%;
        }

        .dropdown-list2 {
            display: none;
            position: absolute;
            background-color: #fff;
            width: 100%;
            border: 1px solid #ddd;
            z-index: 1000;
            list-style-type: none;
            padding: 0;
            margin: 0;
        }

        .dropdown-item2 {
            padding: 10px;
            cursor: pointer;
        }

        .dropdown-item2:hover {
            background-color: #f1f1f1;
        }
    </style>

</head>

<body>
    <div class="container" style="background-color: white;">
        <form action="upd_app.php" method="post" class="mt-4">
            <div class="row">
                <div class="col-md-2">
                    <label for="no" class="form-label mt">S. No.</label>
                    <input type="text" class="form-control form-control-sm " aria-label="no" name="no" value="<?php echo $row2['sno']; ?>" readonly>
                    <input hidden type="text" class="form-control form-control-sm " name="id_no" value="<?php echo $id_srno; ?>" readonly>
                </div>
                <div class="col-md-2">
                    <label class="form-label mt" for="form2Example1">Choose Department :</label>

                    <div class="custom-dropdown">
                        <input type="text" id="dept_name" name="dept_name" class="form-control form-control-sm" value="<?php echo isset($row2['dept_name']) ? $row2['dept_name'] : ''; ?>">
                        <ul class="dropdown-list" id="dropdown-list">
                            <?php
                            $sql = mysqli_query($con, "SELECT `dept_name` FROM `department` WHERE `dlt`='0'");
                            while ($row = mysqli_fetch_array($sql)) {
                            ?>
                                <li class="dropdown-item" onclick="selectItem(this)"><?php echo $row['dept_name']; ?></li>
                            <?php } ?>
                        </ul>
                    </div>
                    <!-- Textbox to display doctor name -->
                </div>
                <div class="col-md-2">
                <label class="form-label mt" for="form2Example1">Dr. Name :</label>
                <input type="text"  class="form-control form-control-sm" id="dept_drname" name="dept_drname" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label mt" for="form2Example1">Select Date :</label>
                    <input type="date" name="date" class="form-control form-control-sm" value="<?php echo $row2['cdate']; ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label mt" for="form2Example1">Select Time :</label>
                    <input type="time" name="time" value="<?php echo $row2['time']; ?>" class="form-control form-control-sm">
                </div>
            </div>

            <div class="row">
                <div class="col-md-3">
                    <label class="form-label mt-3" for="form2Example1">Patient Name :</label>
                    <input type="text" name="pname" required class="form-control form-control-sm" value="<?php echo $row2['name']; ?>" placeholder="Enter Patient Name" />
                </div>
                <div class="col-md-2">
                    <label class="form-label mt-3" for="form2Example1">Husband / Father Name :</label>
                    <input type="text" name="lname" class="form-control form-control-sm" value="<?php echo $row2['last_name']; ?>" placeholder="Enter Name" /><br>
                </div>
                <div class="col-md-2">
                    <label class="mt-3" for="selectedDate">D.O.B :</label>
                    <input type="date" class="form-control form-control-sm" id="dob" value="<?php echo $row2['dob']; ?>" onchange="calculateAge()" name="dob">
                    <!-- <input hidden type="text" class="form-control form-control-sm" id="age" name="age"> -->
                </div>
                <div class="col-md-2">
                    <label class="mt-3" for="selectedDate">Age :</label>
                    <input type="text" class="form-control form-control-sm" id="age" name="age" placeholder="Enter Age" value="<?php echo $row2['age']; ?>" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label mt-3" for="form2Example2">Gender :</label><br>
                    <?php
                    if ($row2['gender'] == 'male') {
                    ?>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" checked id="inlineRadio1" value="male">
                            <label class="form-check-label" for="inlineRadio1">Male</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="inlineRadio2" value="female">
                            <label class="form-check-label" for="inlineRadio2">Female</label>
                        </div><br>
                    <?php
                    } else {
                    ?>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" id="inlineRadio1" value="male">
                            <label class="form-check-label" for="inlineRadio1">Male</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" name="gender" checked id="inlineRadio2" value="female">
                            <label class="form-check-label" for="inlineRadio2">Female</label>
                        </div><br>
                    <?php
                    }
                    ?>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3">
                    <label class="form-label mt-" for="form2Example1">Whatsapp No :</label>
                    <input type="text" name="wno" maxlength="10" value="<?php echo $row2['wno']; ?>" required class="form-control form-control-sm" placeholder="Enter Whatsapp No" />
                </div>
                <div class="col-md-3">
                    <label class="form-label mt-" for="form2Example1">Other No :</label>
                    <input type="text" name="ono" maxlength="10" value="<?php echo $row2['ono']; ?>" class="form-control form-control-sm" placeholder="Enter Other No" />
                </div>
                <div class="col-md-3">
                    <label class="form-label mt-" for="form2Example1">Height(cm) :</label>
                    <input type="text" name="height" value="<?php echo $row2['height']; ?>" class="form-control form-control-sm" placeholder="Enter Height" />

                </div>
                <div class="col-md-3">
                    <label class="form-label mt-" for="form2Example1">Weight(kg) :</label>
                    <input type="text" name="weight" value="<?php echo $row2['weight']; ?>" class="form-control form-control-sm" placeholder="Enter Weight" />
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-3">
                    <label class="form-label mt-" for="form2Example1">Temperature :</label>
                    <input type="text" name="temp" class="form-control form-control-sm" value="<?php echo $row2['temprature']; ?>" placeholder="Enter Temperature" />
                </div>
                <div class="col-md-3">
                    <label class="form-label mt-" for="form2Example1">Pulse :</label>
                    <input type="text" name="pulse" class="form-control form-control-sm" value="<?php echo $row2['pulse']; ?>" placeholder="Enter Pulse" />
                </div>
                <div class="col-md-2">
                    <label class="form-label mt-" for="form2Example1">RR :</label>
                    <input type="text" name="rr" class="form-control form-control-sm" value="<?php echo $row2['rr']; ?>" placeholder="Enter RR" />

                </div>
                <div class="col-md-2">
                    <label class="form-label mt-" for="form2Example1">BP :</label>
                    <input type="text" name="bp" class="form-control form-control-sm" value="<?php echo $row2['bp']; ?>" placeholder="Enter BP" />
                </div>
                <div class="col-md-2">
                    <label class="form-label mt-" for="form2Example1">SPO2 :</label>
                    <input type="text" name="spo2" class="form-control form-control-sm" value="<?php echo $row2['spo2']; ?>" placeholder="Enter SPO2" />
                </div>
            </div>
            <div class="row mt-3">
                <div class="col-md-3">
                    <label class="form-label mt" for="form2Example1">Refering Dr</label>
                    <input type="text" name="ref_dr" value="<?php echo $row2['ref']; ?>" class="form-control form-control-sm" placeholder="Enter Refering Doctor Name" />
                </div>
                <div class="col-md-3">
                    <label for="case_type_main" class="form-label">Case Type</label>
                    <div class="custom-dropdown1">
                        <input type="text" id="case_type" name="case_type" class="form-control form-control-sm" value="<?php echo isset($row2['case_type']) ? $row2['case_type'] : ''; ?>">
                        <ul class="dropdown-list1" id="dropdown-list1">
                            <li class="dropdown-item1" onclick="selectCase(this)">New Case</li>
                            <li class="dropdown-item1" onclick="selectCase(this)">Old Case</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-3">
                    <label for="fees" class="form-label">Fees</label>
                    <div id="div_fees">
                        <input type="number" class="form-control form-control-sm" value="<?php echo $row2['fees']; ?>" aria-label="fees" name="fees" required>
                    </div>
                </div>
                <div class="col-md-3">
                    <label class="form-label mt" for="form2Example1">Status :</label>

                    <div class="custom-dropdown2">
                        <input type="text" id="status" name="status" class="form-control form-control-sm" value="<?php echo isset($row2['status']) ? $row2['status'] : ''; ?>">
                        <ul class="dropdown-list2" id="dropdown-list2">
                            <li class="dropdown-item2" onclick="selectStatus(this)">ARRIVED</li>
                            <li class="dropdown-item2" onclick="selectStatus(this)">BOOKED</li>
                            <li class="dropdown-item2" onclick="selectStatus(this)">SEEN</li>
                            <li class="dropdown-item2" onclick="selectStatus(this)">CANCELLED</li>
                        </ul>
                    </div>

                </div>
            </div>
            <div class="row">
                <div class="col-md-12">
                    <label for="exampleFormControlTextarea1" class="form-label mt-3">Full Address :</label>
                    <textarea class="form-control" name="address" rows="2" placeholder="Enter Full Address">
                    <?php echo $row2['address']; ?>
                    </textarea>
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

    <script>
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

        function selectItem(item) {
            document.getElementById("dept_name").value = item.textContent;
            document.getElementById("dropdown-list").style.display = "none"; // Hide dropdown after selection
        }
        // Show the dropdown list when clicking on the input field
        document.getElementById("dept_name").addEventListener("click", function() {
            document.getElementById("dropdown-list").style.display = "block"; // Show dropdown
        });
        // Hide dropdown if clicked outside
        document.addEventListener("click", function(event) {
            if (!event.target.closest(".custom-dropdown")) {
                document.getElementById("dropdown-list").style.display = "none";
            }
        });

        $(document).ready(function() {
            // Function to perform any action when a case type is selected
            window.selectCase = function(item) {
                var selectedCase = $(item).text(); // Get the selected case type
                $('#case_type').val(selectedCase); // Set the case type in the input field
                $('#dropdown-list1').hide(); // Hide the dropdown after selection
            };

            // Show the dropdown when the input field is clicked
            $('#case_type').on('click', function() {
                $('#dropdown-list1').toggle(); // Show/hide dropdown list
            });

            // Hide dropdown if clicked outside
            $(document).on('click', function(event) {
                if (!$(event.target).closest('.custom-dropdown1').length) {
                    $('#dropdown-list1').hide(); // Hide dropdown
                }
            });
        });

        $(document).ready(function() {
            // Function to perform any action when a status is selected
            window.selectStatus = function(item) {
                var selectedStatus = $(item).text(); // Get the selected status
                $('#status').val(selectedStatus); // Set the status in the input field
                $('#dropdown-list2').hide(); // Hide the dropdown after selection
            };

            // Show the dropdown when the input field is clicked
            $('#status').on('click', function() {
                $('#dropdown-list2').toggle(); // Show/hide dropdown list
            });

            // Hide dropdown if clicked outside
            $(document).on('click', function(event) {
                if (!$(event.target).closest('.custom-dropdown2').length) {
                    $('#dropdown-list2').hide(); // Hide dropdown
                }
            });
        });



        $(document).ready(function() {
            // Function to perform the AJAX request
            function fetchDoctorNames(deptName) {
                $.ajax({
                    url: 'getdept_drname.php',
                    type: 'POST',
                    data: {
                        dept_name: deptName // Send the selected or default department
                    },
                    success: function(response) {
                        $('#dept_drname').val(response); // Set the response in the textbox
                    },
                    error: function(xhr, status, error) {
                        console.error("AJAX Error: " + status + " - " + error);
                    }
                });
            }

            // Get the by-default value of the department name and trigger AJAX if it's present
            var defaultDept = $('#dept_name').val();
            if (defaultDept !== '') {
                fetchDoctorNames(defaultDept); // Fetch doctor names for the default department
            }

            // Trigger when a department is selected from the dropdown
            $('.dropdown-item').on('click', function() {
                var selectedDept = $(this).text(); // Get the selected department name
                $('#dept_name').val(selectedDept); // Set the department name in the input field
                fetchDoctorNames(selectedDept); // Fetch doctor names for the selected department
            });
        });
    </script>
    <?php include 'footer.php'; ?>
</body>

</html>