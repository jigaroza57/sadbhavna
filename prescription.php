<html>

<head>
    <title>Sadbhav General Hospital</title>
    <link rel="icon" type="image/png" href="assets/Logo.png" style="width: 50px;">
    <style>
        @media print {
            table {
                margin-top: 20vw !important;
            }
        }

        .footer {
            position: absolute;
            /* top: 0; */
            right: 10px;
            bottom: 20px;
        }
    </style>
</head>

<body>
    <?php
    include 'connection.php';
    $id_srno = $_GET['_id'];
    $sql = "SELECT * FROM `add_patient` WHERE  id  = '$id_srno'";
    $result = mysqli_query($con, $sql);
    if ($result) {
        $row = mysqli_fetch_assoc($result); // Fetch the first row
    }
    ?>
    <center><br>
        <div class="table-st">
            <table style="margin-top:2%; border:none;width:100%" class="first table" id="mytable2" onclick="printTable()">
                <tr style="border:none;">
                    <center>
                        <td style="border:none;">
                            <b>
                                Name:
                                <?php echo ucfirst($row['name']) . " " . $row['last_name']; ?>
                            </b>
                        </td>
                    </center>
                    <td style="border:none;float:right;text-align:right;">
                        <b>
                            Date:
                            <?php echo date('d-m-Y', strtotime($row['cdate'])); ?><br>
                        </b>
                    </td>
                </tr>
                <tr style="border:none;">
                    <td style="border:none;"> <b> Mobile No.: <?php echo $row['wno']; ?></b></td>
                    <td style="border:none;float:right;text-align:right;">
                        <b>
                            Age :
                            <?php echo $row['age']; ?>
                        </b>
                    </td>
                </tr>
                <tr style="border:none;">
                    <td style="border:none;"> <b> Address: <?php echo $row['address']; ?></b></td>
                </tr>


                <tr class="footer">
                    <td colspan="1"></td>
                    <td style="border:none;float:right;text-align:right;">
                        <?php echo $row['dr']; ?><br><br>
                    </td>
                </tr>
            </table>
        </div>
        <script>
        function printTable() {
            window.print();
        }
    </script>
</body>

</html>