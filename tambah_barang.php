<?php
session_start();

/*
Nanti kalau login sudah aktif:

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


<title>Tambah Barang - tb_capstone</title>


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






<div class="container">



<h1>
Tambah Data Barang
</h1>




<form action="proses_tambah.php" method="POST">





<label>
Nama Barang
</label>


<input 
type="text" 
name="nama_barang"
placeholder="Masukkan nama barang"
required>






<label>
Kategori
</label>


<input 
type="text"
name="kategori"
placeholder="Kategori barang"
required>






<label>
Jumlah Stock
</label>


<input 
type="number"
name="jumlah"
placeholder="Jumlah"
required>






<button type="submit">

Simpan

</button>





</form>



</div>





<script src="assets/js/script.js"></script>


</body>


</html>