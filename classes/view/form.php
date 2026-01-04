
<?php

if (!isset($_SESSION["user"])) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="shortcut icon" href="assets/images/logo2.png" type="image/x-icon">
  <title>Hipre</title>
  <link rel="stylesheet" href="assets/bootstrap-5.3.8-dist/css/bootstrap.css">
  <link rel="stylesheet" href="assets/css/dashboard.css">
</head>
<body>
  <form class="ps-4 pe-4 pt-5" action="save" method="POST">
    <div class="text-danger text-center "> <h3><?php  if (isset($_SESSION["error"])) {
        echo $_SESSION['error'];
    } ?></h3></div>
    <div class=" mb-3">
      <label for="exampleInputEmail1" class="form-label text"><h4>Username:</h4></label>
      <input type="text" class="form-control text-rgb(77, 74, 74)" aria-label="Username" aria-describedby="basic-addon1" name="username" >
    </div>
    <div class="mb-3">
      <label for="exampleInputEmail1" class="form-label text"><h4>Email address:</h4></label>
      <input type="email" class="form-control text-rgb(77, 74, 74)" id="exampleInputEmail1" aria-describedby="emailHelp" name="email">
      
    </div>
    <div class="mb-3">
      <label for="exampleInputPassword1" class="form-label text"><h4>Password:</h4></label>
      <input type="password" class="form-control text-rgb(77, 74, 74)" id="exampleInputPassword1" name="password">
    </div>
    <div id="emailHelp" class="form-text text mt-4">Already have an account <a href="login">click here </a></div>
    <button type="submit" class="btn btn-success mt-3 ps-4 pe-4 pt-2 pb-2">Create Account</button>
  </form>
<script src="assets/bootstrap-5.3.8-dist/js/bootstrap.js" ></script>
</body>
</html>
<?php
} else {
  header("location: dashboard");
}