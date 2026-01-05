<?php 
session_start();

 if(isset($_SESSION['admin_login']) && $_SESSION['admin_login']==true){
   $loggedin=true;
  } 
  else{
    //echo '<script>window.location.replace("http://watch_zone.test/backend/login.php");</script>';
    header('location:login.php');
     }

?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Watch Zone -Home</title>
  <link rel="stylesheet" href=
"https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css"
        integrity=
"sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk"
        crossorigin="anonymous"> 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-iYQeCzEYFbKjA/T2uDLTpkwGzCiq6soy8tYaI1GyVh/UjpbCx/TYkiZhlZB6+fzT" crossorigin="anonymous">
</head>
<?php include 'C:\laragon\www\watch_zone\helper\utility_functions.php'; ?>
<body>
  <!-- Navbar -->

  <nav class="navbar navbar-expand-lg bg-primary">
    <div class="container-fluid">
      <a class="btn btn-outline-danger" href="index.php">Dashboard</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active text-white" aria-current="page" href="index.php">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-white" href="categories.php">Categories</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-white" href="products.php">Products</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-white" href="users.php">Users</a>
          </li>
          <li class="nav-item">
            <a class="nav-link text-white" href="orders.php">Orders</a>
          </li>
        </ul>
        <div class="dropdown border-danger">
          <button class="btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
            <img class="dropdown-toggle" src="../images/user.png" width="26" height="26" alt="">
          </button>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="myaccount.php">My Account</a></li>
          </ul>
        </div>
        <?php
     
       
        function dd($data = '', $exit = 1){
          echo '<pre>';
          print_r($data);
          if($exit == 1)
            exit;
        }
        $con = new mysqli("localhost", "root", "", "watch_zone");
        // Check connection
        if ($con->connect_errno) {
          echo "Failed to connect to MySQL: " . $mysqli->connect_error;
          exit();
        }

        if(isset($_SESSION['admin_login']) && $_SESSION['admin_login']==true){
        $loggedin=true;
        } 
        else{
          $loggedin=false;
        }
        if($loggedin==false){
        echo'<div class="mx-2">
          <a href="login.php" class="btn btn-outline-danger">Login
          </a>
          <a href="signup.php" class="btn btn-outline-danger">Signup
          </a>
        </div>';
        }
        if($loggedin==true){
          echo'<div class="mx-2">
          <a href="logout.php" class="btn btn-outline-danger">LogOut
          </a>
        </div>';

        }
        
        ?>

      </div>
    </div>
  </nav>