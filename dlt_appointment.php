<?php
    include('connection.php');
    $id = $_GET['_id'];
    $q = "DELETE FROM `add_patient` WHERE id = '$id'";
    $res = mysqli_query($con,$q);
    if ($res)
    {
            echo "<script>alert('delete success');
          location.href='home.php';</script>";
    }
    else
    {
        echo "<script>alert('delete fail');
        location.href='home.php';</script>";
    }
?>