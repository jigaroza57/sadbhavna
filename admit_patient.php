<?php
session_start();
include 'nav.php';
include 'connection.php';
$date = date('Y-m-d');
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
          .stl {
               border: 2px solid #ccc;
               border-radius: 10px;
               justify-content: center;
               align-items: center;
               text-align: center;
          }

          .stl_fnt {
               color: #546E93;
               font-size: 50px;
               letter-spacing: 2px;
               opacity: 0.6;
          }

          .title_fnt {
               color: black;
               font-size: 40px;
               letter-spacing: 2px;
               opacity: 0.6;
          }
     </style>
</head>

<body>
     <br>

     <div class="col-md-12" style="background-color:white; padding:20px;">
          <center> <h2 class="title_fnt">Admit Patient</h2></center>
          <form action="admit_data.php" method="post">
               <div class="row">
                    <div class="col-md-2">
                         <label class="form-label mt" for="form2Example1"><b>Select ID :</b></label><br>
                         <select id="sno" name="sno" class="form-control form-control-sm" onchange="displayChildFields(this.value)">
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
                    <div class="col-md-2" id="div_dr">
                         <label class="form-label mt" for="form2Example1"><b> Dr name :</b></label>
                         <input type="text" id="dr" name="dr" class="form-control form-control-sm" readonly placeholder="Doctor Name" />
                    </div>
                    <div class="col-md-2" id="div_name">
                         <label class="form-label" for="form2Example1"><b>Patient Name :</b></label>
                         <input type="text" id="pname" name="pname" class="form-control form-control-sm" placeholder="Patient Name" />
                    </div>
                    <div class="col-md-2">
                         <label class="form-label" for="form2Example1"><b>Room Type :</b></label>
                         <select class="form-control form-control-sm" name="room" id="room" onchange="showRoomOptions()">
                              <option value="Genral Room" selected>General Room</option>
                              <option value="ICU Room">I.C.U Room</option>
                              <option value="NICU Room">N.I.C.U Room</option>
                              <option value="Special Room">Special Room</option>
                         </select>
                    </div>
                    <div class="col-md-2">
                         <label class="form-label" for="roomNo"><b>Room No :</b></label>
                         <select id="roomNo" class="form-control form-control-sm" name="room_no">
                              <!-- Room numbers will be populated here -->
                         </select>
                    </div>
                    <div class="col-md-2">
                         <label class="form-label" for="form2Example1"><b>Room Price :</b></label>
                         <input type="text" name="room_price" class="form-control form-control-sm" placeholder="Room Price" required/>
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
               <br>
               <div class="row">
                    <div class="col-md-4">
                         <label class="form-label mt-2" for="form2Example1"><b> Date :</b></label>
                         <input type="date" class="form-control form-control-sm" id="date" name="date" value="<?php echo $date; ?>">
                    </div>
                    <div class="col-md-4"></div>
                    <div class="col-md-4">
                         <label class="form-label mt-2" for="form2Example1"><b>Time :</b></label>
                         <input type="time" class="form-control form-control-sm" id="time" name="time" value="<?php
                                                                                                              date_default_timezone_set('Asia/Kolkata'); // Set timezone to IST
                                                                                                              echo date('H:i'); ?>">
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
          function showRoomOptions() {
               var roomType = document.getElementById('room').value;
               var roomNoSelect = document.getElementById('roomNo');
               roomNoSelect.style.display = 'block';

               // Clear previous options
               roomNoSelect.innerHTML = '';

               var numberOfRooms = 0;

               // Determine the number of room options based on room type
               switch (roomType) {
                    case 'Genral Room':
                         numberOfRooms = 15;
                         break;
                    case 'ICU Room':
                         numberOfRooms = 3;
                         break;
                    case 'NICU Room':
                         numberOfRooms = 3;
                         break;
                    case 'Special Room':
                         numberOfRooms = 8;
                         break;
               }

               // Populate room number options
               for (var i = 1; i <= numberOfRooms; i++) {
                    var option = document.createElement('option');
                    option.value = i;
                    option.text = i;
                    roomNoSelect.appendChild(option);
               }
          }

          // Trigger the dropdown population for the default selected option on page load
          window.onload = function() {
               showRoomOptions();
          };
     </script>

</body>

</html>