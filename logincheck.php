<?php
session_start();
include 'connection.php';

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['pass'];

    $sql = "SELECT * FROM registration WHERE email = '$email' AND password = '$pass'";
    $result = mysqli_query($con, $sql);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        // Set session variables
        $_SESSION['madmin']['id'] = $row['id'];
        $_SESSION['madmin']['name'] = $row['name'];
        echo '<script>
                window.location.href = "home.php";
            </script>';
    } else {
        echo '<script>
            alert("Login Failed. Please check your credentials.");
            window.location.href = "index.php";
        </script>';
    }
}
