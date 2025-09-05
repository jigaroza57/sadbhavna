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
    <style>
        /* General container styling */
        .container {
            background-color: #f9f9f9;
        }

        /* Cards and inputs */
        .shadow-sm {
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .rounded {
            border-radius: 8px;
        }

        .btn-sm {
            padding: 5px 15px;
            border-radius: 20px;
        }

        /* Custom form controls */
        select.form-control-sm {
            /* padding: 8px; */
            border-radius: 4px;
        }

        /* Button hover effect */
        .btn-sm:hover {
            background-color: #394f6b;
            transition: background-color 0.3s ease;
        }

        /* Responsive alignment */
        @media (max-width: 768px) {
            .d-flex {
                flex-direction: column;
            }

            button,
            select {
                margin-top: 10px;
            }
        }

        .stl_fnt {
            color: black;
            font-size: 24px;
            letter-spacing: 2px;
            opacity: 0.6;
        }
    </style>
</head>

<body>
    <?php include 'nav.php'; ?>
    <div class="container mt-4 p-4 rounded shadow-sm" style="background-color: #f9f9f9;">
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="p-3 bg-white rounded shadow-sm">
                    <h4 class="stl_fnt mb-3"><label>1. All Appointment List</label></h4>
                    <form method="post" action="report1.php" class="d-flex align-items-center flex-wrap" style="gap: 45px;">
                        <div class="d-flex flex-column">
                            <label for="s_date">Start Date</label>
                            <input type="date" class="form-control form-control-sm" name="s_date" id="s_date" style="max-width: 200px;">
                        </div>
                        <div>
                            <h5 style="margin-top:40px;">To</h5>
                        </div>
                        <div class="d-flex flex-column">
                            <label for="e_date">End Date</label>
                            <input type="date" class="form-control form-control-sm" name="e_date" id="e_date" style="max-width: 200px;">
                        </div>
                        <button class="btn btn-sm ml-auto" type="submit" style="background-color:#546E93;color:white;border:none;font-weight:bold;">Report</button>
                    </form>
                </div>
            </div>

            <div class="col-md-6">
                <div class="p-3 bg-white rounded shadow-sm">
                    <h4 class="stl_fnt mb-3"><label>2. Discharge Patient List</label></h4>
                    <form method="post" action="report2.php" class="d-flex align-items-center flex-wrap" style="gap: 45px;">
                        <div class="d-flex flex-column">
                            <label for="s_date">Start Date</label>
                            <input type="date" class="form-control form-control-sm" name="s_date" id="s_date" style="max-width: 200px;">
                        </div>
                        <div>
                            <h5 style="margin-top:40px;">To</h5>
                        </div>
                        <div class="d-flex flex-column">
                            <label for="e_date">End Date</label>
                            <input type="date" class="form-control form-control-sm" name="e_date" id="e_date" style="max-width: 200px;">
                        </div>
                        <button class="btn btn-sm ml-auto" type="submit" style="background-color:#546E93;color:white;border:none;font-weight:bold;">Report</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <div class="p-3 bg-white rounded shadow-sm">
                    <h4 class="stl_fnt mb-3"><label>3. Case Type</label></h4>
                    <form method="post" action="report3.php" class="d-flex align-items-center flex-wrap" style="gap: 25px;">
                        <div class="d-flex flex-column">
                            <label for="case_type">Case Type</label>
                            <select class="form-control form-control-sm" name="case_type" id="case_type" style="max-width: 150px;">
                                <option value="New Case">New Case</option>
                                <option value="Old Case">Old Case</option>
                            </select>
                        </div>
                        <div class="d-flex flex-column">
                            <label for="s_date">Start Date</label>
                            <input type="date" class="form-control form-control-sm" name="s_date" id="s_date" style="max-width: 150px;" required>
                        </div>
                        <div>
                            <h5 style="margin-top: 40px;">To</h5>
                        </div>
                        <div class="d-flex flex-column">
                            <label for="e_date">End Date</label>
                            <input type="date" class="form-control form-control-sm" name="e_date" id="e_date" style="max-width: 150px;" required>
                        </div>
                        <button class="btn btn-sm ml-auto" type="submit" style="background-color:#546E93;color:white;border:none;font-weight:bold;">Report</button>
                    </form>
                </div>
            </div>

            <div class="col-md-6">
                <div class="p-3 bg-white rounded shadow-sm">
                    <h4 class="stl_fnt mb-3"><label>4. Doctor Wise Appointment</label></h4>
                    <form action="report4.php" method="post" class="d-flex align-items-center flex-wrap" style="gap:15px;">
                        <div class="d-flex flex-column">
                            <label for="case_type">Dr. Name</label>
                            <select class="form-control form-control-sm" name="dr_name" style="max-width: 150px;">
                                <?php
                                $sql = "SELECT * FROM `department` WHERE dr_name !='-'";
                                $res = mysqli_query($con, $sql);
                                foreach ($res as $row) {
                                ?>
                                    <option value="<?php echo $row['dr_name']; ?>"><?php echo $row['dr_name']; ?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                        <div class="d-flex flex-column">
                            <label for="s_date">Start Date</label>
                            <input type="date" class="form-control form-control-sm" name="s_date" id="s_date" style="max-width: 150px;" required>
                        </div>
                        <div>
                            <h5 style="margin-top: 40px;">To</h5>
                        </div>
                        <div class="d-flex flex-column">
                            <label for="e_date">End Date</label>
                            <input type="date" class="form-control form-control-sm" name="e_date" id="e_date" style="max-width: 150px;" required>
                        </div>
                        <button class="btn btn-sm ml-auto" type="submit" style="background-color:#546E93;color:white;border:none;font-weight:bold;">Report</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="p-3 bg-white rounded shadow-sm">
                    <h4 class="stl_fnt mb-3"><label>5. Department Wise Appointment</label></h4>
                    <form action="report5.php" method="post" class="d-flex align-items-center flex-wrap" style="gap:25px;">
                        <div class="d-flex flex-column">
                            <label for="case_type">Department</label>
                            <select class="form-control form-control-sm" name="department">
                                <?php
                                $sql = "SELECT * FROM `department`";
                                $res = mysqli_query($con, $sql);
                                foreach ($res as $row) {
                                ?>
                                    <option value="<?php echo $row['dept_name']; ?>"><?php echo $row['dept_name']; ?></option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>
                        <div class="d-flex flex-column">
                            <label for="s_date">Start Date</label>
                            <input type="date" class="form-control form-control-sm" name="s_date" id="s_date" style="max-width: 150px;" required>
                        </div>
                        <div>
                            <h5 style="margin-top: 40px;">To</h5>
                        </div>
                        <div class="d-flex flex-column">
                            <label for="e_date">End Date</label>
                            <input type="date" class="form-control form-control-sm" name="e_date" id="e_date" style="max-width: 150px;" required>
                        </div>
                        <button class="btn btn-sm ml-auto" type="submit" style="background-color:#546E93;color:white;border:none;font-weight:bold;">Report</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>
    <br><br><br><br>
    <br><br>
    <?php include 'footer.php'; ?>
</body>

</html>