<?php
session_start();

/*
Kalau nanti login sudah dibuat,
bisa aktifkan ini:

if(isset($_SESSION['admin'])){
    header("Location: home.php");
    exit;
}

*/

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>TB Capstone Project</title>


<link rel="stylesheet" href="assets/css/style.css">

</head>


<body>


<nav>


    <div class="logo">

        TB CAPSTONE

    </div>



    <ul>

        <li>
            <a href="index.php">
                Home
            </a>
        </li>


        <li>
            <a href="stock.php">
                Stock
            </a>
        </li>


        <li>
            <a href="tambah_barang.php">
                Atur Stock
            </a>
        </li>


    </ul>


</nav>





<section class="hero">



    <div class="hero-text">


        <h1>
            Sistem Manajemen Stock
        </h1>


        <p>
            Kelola data barang, jumlah stock,
            dan transaksi dengan mudah.
        </p>



        <button onclick="welcome()">

            Mulai Sekarang

        </button>



    </div>





    <div class="hero-image">


        <img src="assets/img/warehouse.png" alt="warehouse">


    </div>




</section>





<script src="assets/js/script.js"></script>


</body>

</html>