
<?php

$controller = new \app\control\FormControl;

if (isset($_SESSION["user"]) && $controller -> check($_SESSION["user"])["user_type"] == "member") {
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
  <nav class="navbar navbar-expand-lg d-flex mt-0 mb-0 bg-rgb(45, 43, 43)" data-bs-theme="dark" style="background-color: rgb(77, 74, 74);">
    <div class="container-fluid d-flex">
      <a class="navbar-brand fw-bold fs-4 ms-2" href="dashboard"><img src="assets/images/logo.png" alt=""></a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse " id="navbarNavDropdown">
        <ul class="navbar-nav ms-auto">
          <li class="nav-item ">
            <a class="nav-link fs-6 text-rgb(143, 212, 212)" aria-current="page" id="color1" href="dashboard">DASHBOARD</a>
          </li>
          <li class="nav-item">
            <a class="nav-link fs-6 text-rgb(143, 212, 212) ms-4" id="color2" href="withdraw">WITHDRAW</a>
          </li>
          <li class="nav-item">
            <a class="nav-link fs-6 text-rgb(143, 212, 212) ms-4" id="color2" href="change-profile">CHANGE PASSWORD</a>
          </li>
          <li class="nav-item">
            <a class="nav-link fs-6 text-rgb(143, 212, 212) ms-4" id="color2" href="distroy">LOGOUT</a>
          </li>
          <li class="nav-item">
            <a class="nav-link fs-6 text-rgb(143, 212, 212) ms-4" id="color2" href="#"></a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <form class="ps-4 pe-4 pt-5" style="background-color: rgb(65, 63, 63);" action="invest" method="post">
    <div class="text-danger text-center "> <h3><?php if (isset($_SESSION["invest"])) {
        echo $_SESSION['invest'];
    } 
    ?></h3></div>
    <div class="mb-3 ">
      <label for="exampleInputEmail1 " class="form-label text"><h5>Package Type</h5></label>
      <select class="form-control text-rgb(77, 74, 74)" id="exampleInputtext1" aria-describedby="emailHelp" name="plans"  >
        <option class="div2 "></option>
        <option value="starter" class="text div2">Starter Plan</option>
        <option value="standard" class="text div2">Standard Plan</option>
        <option value="advanced" class="text div2">Advanced Plan</option>
      </select>
      <div id="emailHelp" class="form-text text">You can choose any package of your choice here.</div>
    </div>
    <div class="mb-3">
      <label for="exampleInputPassword1" class="form-label text"><h5>Amount To Invest</h5></label>
      <input type="number" class="form-control text-rgb(77, 74, 74)" id="exampleInputnumber1" name="amount">
    </div>
    <button type="submit" class="btn div1 text ps-5 pe-5 mt-3 text">Invest</button>
  </form>
<script src="assets/bootstrap-5.3.8-dist/js/bootstrap.js" ></script>
</body>
</html>
<?php
} else if ($controller -> check($_SESSION["user"])["user_type"] == "admin") {
  header("location: admin");
} else {
  header("location: form");
}