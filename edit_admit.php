<?php
session_start();
include 'nav.php';
include 'connection.php';
$date = date('Y-m-d');
$id = $_GET['_id'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
     <meta charset="UTF-8">
     <meta http-equiv="X-UA-Compatible" content="IE=edge">
     <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <title>Admit Patient</title>
     <!-- Select2 CSS -->
     <link rel="stylesheet" href="assets/bootstrap/css/select2.min.css">
     <!-- Select2 JS -->
     <script src="assets/bootstrap/js/select2.min.js"></script>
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

          .dropdown-list2 {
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

          .dropdown-list2 li {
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
               max-height: 200px;
               /* Set the maximum height for the dropdown list */
               overflow-y: auto;
               /* Add a vertical scrollbar when necessary */
          }

          .stl {
               border: 2px solid #ccc;
               border-radius: 10px;
               justify-content: center;
               align-items: center;
               text-align: center;
          }
          .stl_fnt{
               color:#546E93;
               font-size:50px;
               letter-spacing: 2px;
               opacity: 0.6;
          }
     </style>

</head>

<body>

     <?php
     $sql = "select * from admit_patient where sno = '$id' AND status = '0'";
     $result = mysqli_query($con, $sql);
     foreach ($result as $edit) {
     }
     ?>
     <br>
     <div class="col-md-12" style="background-color:white; padding:20px;">

          <form action="edit_admit_data.php" method="post">
               <div class="row">
                    <div class="col-md-2">
                         <label class="form-label mt" for="form2Example1"><b>Select ID :</b></label><br>
                         <input type="text" id="sno" name="sno" class="form-control form-control-sm" readonly value="<?php echo $edit['sno']; ?>" />
                    </div>
                    <div class="col-md-2" id="div_dr">
                         <label class="form-label mt" for="form2Example1"><b> Dr name :</b></label>
                         <input type="text" id="dr" name="dr" class="form-control form-control-sm" value="<?php echo $edit['dr_name']; ?>" readonly placeholder="Doctor Name" />
                    </div>
                    <div class="col-md-2" id="div_name">
                         <label class="form-label" for="form2Example1"><b>Patient Name :</b></label>
                         <input type="text" id="pname" name="pname" class="form-control form-control-sm" value="<?php echo $edit['name']; ?>" placeholder="Patient Name" />
                    </div>
                    <div class="col-md-2">
                         <label class="form-label" for="form2Example1"><b>Room Type :</b></label>
                         <input type="text" id="room" name="room" class="form-control form-control-sm" value="<?php echo $edit['room_type']; ?>" />
                         <ul class="dropdown-list2">
                              <li onclick="selectStatus2(this)">Semi Special Room (NON AC)</li>
                              <li onclick="selectStatus2(this)">Semi Special Room (AC)</li>
                              <li onclick="selectStatus2(this)">Special Room (NON AC)</li>
                              <li onclick="selectStatus2(this)">Special Room (AC)</li>
                              <li onclick="selectStatus2(this)">Delux Room (NON AC)</li>
                              <li onclick="selectStatus2(this)">Delux Room (AC)</li>
                              <li onclick="selectStatus2(this)">Suit Room</li>
                         </ul>
                    </div>
                    <div class="col-md-2">
                         <label class="form-label" for="form2Example1"><b>Room No :</b></label>
                         <input type="text" name="room_no" class="form-control form-control-sm" value="<?php echo $edit['room_no']; ?>" placeholder="Room Number" />
                    </div>
                    <div class="col-md-2">
                         <label class="form-label" for="form2Example1"><b>Room Price :</b></label>
                         <input type="text" name="room_price" class="form-control form-control-sm" value="<?php echo $edit['room_price']; ?>" placeholder="Room Price" />
                    </div>
                  

               </div>
               <br>
               <div class="stl row p-3">
                    <h2 class="stl_fnt">General Room</h2>
                    <div class="col-md-2">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>1</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='g1' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'g1') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='g1' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>

                    <div class="col-md-2">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>2</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='g2' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'g2') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='g2' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>

                    <div class="col-md-2">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>3</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='g3' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'g3') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='g3' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>

                    <div class="col-md-2">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>4</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='g4' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'g4') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='g4' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>

                    <div class="col-md-2">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>5</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='g5' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'g5') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='g5' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>

                    <div class="col-md-2">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>6</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='g6' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'g6') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='g6' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>

                    <div class="col-md-2 mt-4">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>7</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='g7' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'g7') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='g7' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>

                    <div class="col-md-2 mt-4">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>8</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='g8' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'g8') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='g8' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>

                    <div class="col-md-2 mt-4">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>9</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='g9' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'g9') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='g9' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>

                    <div class="col-md-2 mt-4">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>10</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='g10' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'g10') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='g10' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>

                    <div class="col-md-2 mt-4">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>11</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='g11' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'g11') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='g11' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>

                    <div class="col-md-2 mt-4">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>12</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='g12' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'g12') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='g12' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>
                    <div class="col-md-2 mt-4">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>13</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='g13' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'g13') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='g13' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>

                    <div class="col-md-2 mt-4">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>14</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='g14' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'g14') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='g14' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>

                    <div class="col-md-2 mt-4">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>15</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='g15' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'g15') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='g15' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>

               </div>
               <div class="stl row p-3 mt-4">
                    <h2 class="stl_fnt">I.C.U Room</h2>
                    <div class="col-md-3">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>1</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='i1' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'i1') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='i1' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>
                    <div class="col-md-3">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>2</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='i2' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'i2') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='i2' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>
                    <div class="col-md-3">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>3</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='i3' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'i3') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='i3' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>

               </div>
               <div class="stl row p-3 mt-4">
                    <h2 class="stl_fnt">N.I.C.U Room</h2>
                    <div class="col-md-3">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>1</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='n1' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'n1') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='n1' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>
                    <div class="col-md-3">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>2</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='n2' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'n2') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='n2' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>
                    <div class="col-md-3">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>3</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='n3' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 'n3') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='n3' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>

               </div>
               <div class="stl row p-3 mt-4">
                    <center>
                         <h2 class="stl_fnt">Special Room</h2>
                    </center>
                    <div class="col-md-3">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>1</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='s1' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 's1') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='s1' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>
                    <div class="col-md-3">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>2</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='s2' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 's2') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='s2' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>
                    <div class="col-md-3">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>3</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='s3' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 's3') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='s3' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>
                    <div class="col-md-3">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>4</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='s4' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 's4') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='s4' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>

                    <div class="col-md-3 mt-4">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>5</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='s5' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 's5') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='s5' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>
                    <div class="col-md-3 mt-4">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>6</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='s6' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 's6') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='s6' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>
                    <div class="col-md-3 mt-4">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>7</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='s7' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 's7') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='s7' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>
                    <div class="col-md-3 mt-4">
                         <div style="border:2px solid black;border-radius:10px;height:140px;" class="p-2">
                              <h5>8</h5>
                              <?php
                              $sql = "SELECT * FROM admit_patient WHERE bed_no ='s8' AND status = '0'";
                              $result = mysqli_query($con, $sql);
                              // Check if there are any rows returned
                              if (mysqli_num_rows($result) > 0) {
                                   foreach ($result as $row) {
                                        $room = $row['room_type'];
                                        $name = $row['name'];
                                        $bed_no = $row['bed_no'];
                                        if ($bed_no == 's8') {
                                             echo "<b style='font-size:17px;'>" . ucfirst($name) . "</b><br>";
                                        }
                                   }
                              } else {
                              ?>
                                   <input id='bed' name='bed' value='s8' type='checkbox'>
                              <?php
                              }
                              ?>
                         </div>
                    </div>
               </div>
               <br>
               <div class="row">
                    <div class="col-md-4">
                         <label class="form-label mt-2" for="form2Example1"><b> Date :</b></label>
                         <input type="date" class="form-control form-control-sm" id="date" name="date" value="<?php echo $edit['date']; ?>">
                    </div>
                    <div class="col-md-4"></div>
                    <div class="col-md-4">
                         <label class="form-label mt-2" for="form2Example1"><b>Time :</b></label>
                         <input type="time" class="form-control form-control-sm" id="time" name="time" value="<?php echo $edit['time']; ?>">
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
               $('#sno').select2();
          });
     </script>
     <script>
          function displayChildFields(sno) {
               if (sno === "") {
                    document.getElementById("dr")[0].value = "";
                    document.getElementsByName("pname")[0].value = "";

                    return;
               }

               // AJAX request to fetch patient details
               var xhr = new XMLHttpRequest();
               xhr.open("GET", "fetch_patient_details.php?sno=" + sno, true);
               xhr.onload = function() {
                    if (this.status === 200) {
                         var patient = JSON.parse(this.responseText);

                         document.getElementById("dr").value = patient.dr;
                         document.getElementsByName("pname")[0].value = patient.name;

                    }
               };
               xhr.send();
          }
     </script>
     <script>
          function selectStatus2(item) {
               var inputElement = document.getElementById('room');
               inputElement.value = item.innerText;
               hideRefDoctorDropdown();
          }

          function hideRefDoctorDropdown() {
               var refDoctorDropdownList = document.querySelector('.dropdown-list2');
               refDoctorDropdownList.style.display = 'none';
          }

          document.getElementById('room').addEventListener('click', function() {
               var refDoctorDropdownList = document.querySelector('.dropdown-list2');
               if (refDoctorDropdownList.style.display === 'none' || refDoctorDropdownList.style.display === '') {
                    refDoctorDropdownList.style.display = 'block';
               } else {
                    refDoctorDropdownList.style.display = 'none';
               }
          });

          document.addEventListener('click', function(event) {
               var isRefDoctorClickInside = document.getElementById('room').contains(event.target);
               var refDoctorDropdownList = document.querySelector('.dropdown-list2');
               if (!isRefDoctorClickInside && refDoctorDropdownList.style.display === 'block') {
                    hideRefDoctorDropdown();
               }
          });
     </script>
</body>

</html>