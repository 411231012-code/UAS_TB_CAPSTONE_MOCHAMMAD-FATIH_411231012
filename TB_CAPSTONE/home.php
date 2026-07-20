<?php
session_start();

/*
  Nanti kalau sudah pakai login aktifkan ini:

if(!isset($_SESSION['admin'])){
    header("Location: index.php");
    exit;
}

*/

?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard - TB Capstone</title>

<link rel="stylesheet" href="assets/css/style.css">

</head>


<body>


<div class="dashboard">


    <!-- SIDEBAR -->

    <aside class="sidebar">


        <div class="sidebar-logo">

            TB CAPSTONE

        </div>



        <ul class="menu">


            <li>
                <a href="home.php">
                    🏠 Dashboard
                </a>
            </li>


            <li>
                <a href="stock.php">
                    📦 Data Stock
                </a>
            </li>


            <li>
                <a href="tambah_barang.php">
                    ➕ Tambah Barang
                </a>
            </li>




            <li>
                <a href="logout.php">
                    🚪 Logout
                </a>
            </li>


        </ul>


    </aside>





    <!-- MAIN CONTENT -->


    <main class="main-content">



        <header class="dashboard-header">


            <div>

                <h1>
                    Dashboard
                </h1>


                <p>
                    Selamat datang kembali, Admin
                </p>

            </div>



            <div class="profile">

                👤 Admin

            </div>


        </header>





        <!-- STATISTIC CARD -->


        <section class="stat-card-container">



            <div class="stat-card">

                <div class="icon">
                    📦
                </div>


                <div>

                    <h3>Total Barang</h3>

                    <h2>
                        120
                    </h2>

                </div>


            </div>





            <div class="stat-card">

                <div class="icon">
                    📥
                </div>


                <div>

                    <h3>Stock Masuk</h3>

                    <h2>
                        50
                    </h2>

                </div>


            </div>





            <div class="stat-card">

                <div class="icon">
                    📤
                </div>


                <div>

                    <h3>Stock Keluar</h3>

                    <h2>
                        20
                    </h2>

                </div>


            </div>





            <div class="stat-card">

                <div class="icon">
                    ⚠️
                </div>


                <div>

                    <h3>Stock Menipis</h3>

                    <h2>
                        5
                    </h2>

                </div>


            </div>



        </section>






        <!-- TABLE -->


        <section class="dashboard-table">


            <h2>
                Stock Terbaru
            </h2>



            <table>


                <tr>

                    <th>No</th>

                    <th>Nama Barang</th>

                    <th>Kategori</th>

                    <th>Jumlah</th>

                    <th>Status</th>

                </tr>



                <tr>

                    <td>1</td>

                    <td>Laptop Asus</td>

                    <td>Elektronik</td>

                    <td>15</td>

                    <td>Tersedia</td>

                </tr>



                <tr>

                    <td>2</td>

                    <td>Mouse Wireless</td>

                    <td>Aksesoris</td>

                    <td>30</td>

                    <td>Tersedia</td>

                </tr>




                <tr>

                    <td>3</td>

                    <td>Keyboard</td>

                    <td>Aksesoris</td>

                    <td>5</td>

                    <td>Menipis</td>

                </tr>


            </table>


        </section>




    </main>


</div>



<script src="assets/js/script.js"></script>


</body>

</html>