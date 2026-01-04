<?php

$controller = new \app\control\FormControl;

if (isset($_SESSION["user"]) && $controller -> check($_SESSION["user"])["user_type"] == "admin") {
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
          <li class="nav-item">
            <a class="nav-link fs-6 text-rgb(143, 212, 212) ms-4" id="color2" href="change-profile-admin">CHANGE PASSWORD</a>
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

  <p class="pt-5 text fs-1 fw-bold text-center pb-5">
    Account Created
  </p>

  <table class="table table-striped table-hover pt-0">
    <thead >
      <tr>
        <th scope="col">S/N</th>
        <th scope="col">USERNAME</th>
        <th scope="col">EMAIL</th>
        <th scope="col">PLAN</th>
        <th scope="col">AMOUNT INVESTED</th>
        <th scope="col">AMOUNT WITHDRAWN</th>
        <th scope="col">TOTAL PROFIT</th>
        <th scope="col">ACCOUNT AGE</th>
      </tr>
    </thead>
    <tbody>
      <tr>
      <?php
        $controller = new \app\control\FormControl;
        $controller -> adminControl("users");
      ?>
      </tr>
    </tbody>
  </table>

  <p class="pt-5 text fs-2 fw-bold text-center pb-5">
    Accept Transaction
  </p>

  <table class="table table-striped table-hover">
    <thead >
      <tr>
        <th scope="col">S/N</th>
        <th scope="col">TYPE OF TRANSACTION</th>
        <th scope="col">USERNAME</th>
        <th scope="col">TIME OF TRANSACTION</th>
        <th scope="col">AMOUNT</th>
        <th scope="col">CONFIRM</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <?php
          $controller = new \app\control\FormControl;
          $controller -> adminControl("pending");
        ?>
      </tr>
    </tbody>
  </table>

  <p class="pt-5 text fs-2 fw-bold text-center pb-5">
    Transaction History
  </p>

  <table class="table table-striped table-hover">
    <thead >
      <tr>
        <th scope="col">S/N</th>
        <th scope="col">TYPE OF TRANSACTION</th>
        <th scope="col">USERNAME</th>
        <th scope="col">AMOUNT</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <?php
          $controller = new \app\control\FormControl;
          $controller -> adminControl("history");
        ?>
      </tr>
    </tbody>
  </table>
<script src="assets/bootstrap-5.3.8-dist/js/bootstrap.js" ></script>
</body>
</html>
<?php
} else if ($controller -> check($_SESSION["user"])["user_type"] == "member") {
  header("location: dashboard");
} else {
  header("location: form");
}