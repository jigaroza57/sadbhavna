<?php
error_reporting(0);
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
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="assets/bootstrap/css/bootstrap4.min.css">
    <link rel="stylesheet" href="assets/bootstrap/css/all.min.css" />
    <link href="assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <script src="assets/bootstrap/js/jquery-3.6.0.min.js"></script>
</head>
<style>
    a {
        text-decoration: none !important;
        color: black !important;
    }
</style>

<body>
    <!-- navbar start -->
    <nav class="navbar navbar-expand-lg navbar-light bg-ligth sticky-top" style=" background-color:#546E93; color:white ;">
        <div class="container-fluid d-flex justify-content-between align-items-center">
            <!-- Logo -->
            <div class="d-flex align-items-center">
                <img src="assets/Logo.png" alt="" width="50px">
            </div>

            <!-- Navbar Toggler (for mobile view) -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <!-- Navbar Links -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a class="nav-link" href="home.php">
                            <img src="assets/calendar-days-solid.svg" class="mx-1" style="height: 2vh; " alt=""> Appointments
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Case
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                            <li><a class="dropdown-item" href="addpatientform.php">New Case</a></li>
                            <li><a class="dropdown-item" href="appointmentdis.php">Old Case</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdownMenuLink" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            I.P.D
                        </a>
                        <ul class="dropdown-menu" aria-labelledby="navbarDropdownMenuLink">
                            <li><a class="dropdown-item" href="admit_patient.php">Admit Patient</a></li>
                            <li><a class="dropdown-item" href="view_admit.php">View Admit Patient</a></li>
                            <!-- <li><a class="dropdown-item" href="discharge_summary.php">Discharge Patient</a></li> -->
                            <li><a class="dropdown-item" href="view_discharge.php">View Discharge Patient</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link " href="reports.php" role="button">
                            Reports
                        </a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link " href="backup.php" role="button">
                           <font color="white"><b style="border:4px solid #791716">&nbsp;BACKUP&nbsp;</b></font>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- User Info -->
            <div class="align-items-center">
                <a href="#">
                    <img src="assets/table-cells-solid.svg" style="height: 4vh;" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight" alt="">
                    <!-- <i class="fa-sharp fa-solid fa-table-cells" data-bs-toggle="offcanvas" data-bs-target="#offcanvasRight" aria-controls="offcanvasRight"></i> -->
                </a>
                <div class="offcanvas offcanvas-end" style="width: 32%;height: 90%;margin-top: 66px;border-bottom-right-radius: 40%;" tabindex="-1" id="offcanvasRight" aria-labelledby="offcanvasRightLabel">
                    <div class="offcanvas-body">
                        <h5 style="color: #546E93;"><b>-Support</b></h5>
                        <div class="row" style="margin-left: 87px;">
                            <div>
                                <a href="http://www.apexsoftwarehouse.com/" target="_blank">
                                    <img src="int.png" width="6%"></img>
                                    <b>
                                        <font color="black"><u>www.apexsoftwarehouse.com</u></font>
                                    </b>
                                </a>
                            </div>
                        </div>
                        <div>
                            <img src="apex.jpeg" width="60%" style="margin-left: 60px;margin-top: 10px;"></img>
                        </div>
                        <div style="margin-top: 10px;color: black;">
                            <img src="phone.jpeg" width="5%"></img><b> Bhavnagar : 90995 31811</b><br>
                            <img src="location.jpeg" width="5%"></img><b> Bhavnagar | Ahemdabad | Surat</b>
                        </div>
                        <br>
                        <div class="mt-3">
                            <a href="https://www.facebook.com/apexbhavnagar/" target="_blank"><img src="facebook.jpeg" height="40%" width="8%"></img></a>
                            <a href="https://twitter.com/apexsoftwareho1" target="_blank"><img src="twitter.jpeg" height="40%" width="9%"></img></a>
                            <a href="https://instagram.com/apexsoftwarehouse?igshid=YmMyMTA2M2Y=" target="_blank"><img src="instagram.jpeg" height="40%" width="8%"></img></a>
                            <a href="https://youtube.com/channel/UCS6mvQBxTUBqf_W7mXW_GcA" target="_blank"><img src="youtub.jpeg" height="40%" width="8%"></img></a>
                        </div>
                    </div>
                </div>
            </div>&ensp;&ensp;&ensp;&ensp;&ensp;&ensp;
            <!-- Logout Button -->
            <div class="dropdown">
                <form action="logout.php" method="post">
                    <button class="btn" id="logout" name="logout" type="submit">
                        <img src="assets/right-to-bracket-solid.svg" style="height: 4vh;" alt="">
                        <!-- <i class="fa-solid fa-right-from-bracket" style="color: white; font-size: 25px;"></i> -->
                    </button>
                </form>

            </div>
        </div>
    </nav>

    <script src="assets/bootstrap/js/popper.min.js"></script>
    <script src="assets/bootstrap/js/bootstrap.min.js"></script>
    <script src="assets/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>