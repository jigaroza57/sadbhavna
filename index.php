<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sadbhav General Hospital</title>
  <link rel="icon" type="image/png" href="assets/Logo.png" style="width: 50px;">


  <link href="assets/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-image: url("assets/bg.jpg");
      background-repeat: no-repeat;
      background-position: center;
      background-attachment: cover;
      height: 100vh;
      overflow: hidden;
    }
  </style>
</head>

<body>

  <div class="container" style="align-items: center; justify-content: center;  border: 1;">
    <div class="row mt-5">
      <div class="col-md-4"></div>
      <div class="col-md-4" style="box-shadow: 1px 1px 10px 1px rgba(0,0,0,.3); border-radius: 10px; padding: 10px; background-color: white;">
        <center>
          <img src="assets/Logo.png" alt="" width='100px'>
        </center>
        <h4 class="text-center mt-3 " style='color: #546E93;'>Login</h4>
        <p style="font-size:20px ;" class="text-center">Welcome ! Please enter your details.</p>
        <form action="logincheck.php" method="post">
          <!-- Email input -->
          <div class="form-outline mb-4 mt-4">
            <label class="form-label" for="form2Example1">Email address :</label>
            <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required />
          </div>
          <!-- Password input -->
          <div class="form-outline mb-4">
            <label class="form-label" for="form2Example2">Password :</label>
            <input type="password" id="pass" name="pass" class="form-control" placeholder="password" required />
          </div>
          <!-- Submit button -->
          <center>
            <button style="width: 300px;  background-color:#546E93; color:white ;border: solid #bb9042;" type="submit" id="login" name="login" class="btn btn-primary btn-block mb-2"><b>Login</b></button>
          </center>
          <!-- Register buttons -->
        </form>
      </div>
      <div class="col-md-4"></div>
    </div>
  </div>

  <!-- bootstrap js link -->
  <script src="assets/bootstrap/js/popper.min.js"></script>
</body>

</html>