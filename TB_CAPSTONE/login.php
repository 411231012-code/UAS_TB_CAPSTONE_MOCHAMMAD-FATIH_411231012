<?php

session_start();

if(isset($_SESSION['username'])){

    header("location: home.php");

    exit;

}

?>


<!DOCTYPE html>

<html lang="en">


<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">


<title>
Login - TB Capstone
</title>


<link rel="stylesheet" href="assets/css/style.css">


</head>


<body class="login-body">



<div class="login-container">



<div class="login-card">



<img src="assets/img/logo.png" 
class="login-logo"
alt="logo">



<h1>
TB CAPSTONE
</h1>



<p>
Sistem Manajemen Stock
</p>




<form action="proses_login.php" method="POST">



<label>
Username
</label>


<input 
type="text"
name="username"
placeholder="Masukkan username"
required>



<label>
Password
</label>


<input 
type="password"
name="password"
placeholder="Masukkan password"
required>



<button type="submit">
Login
</button>



</form>



</div>



</div>




</body>


</html>