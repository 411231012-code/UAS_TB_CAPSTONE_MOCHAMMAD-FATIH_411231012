<?php
include "koneksi.php";

if (!isset($_GET['id'])) {
    header("Location: stock.php");
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM tb_barang WHERE id_barang='$id'");

if(mysqli_num_rows($query)==0){
    echo "<script>
    alert('Data tidak ditemukan');
    window.location='stock.php';
    </script>";
    exit;
}

$row = mysqli_fetch_assoc($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Barang</title>
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<div class="container">

<h2>Edit Data Barang</h2>

<form action="proses_edit.php" method="POST">

<input type="hidden" name="id_barang" value="<?= $row['id_barang']; ?>">

<label>Nama Barang</label>
<input type="text" name="nama_barang"
value="<?= $row['nama_barang']; ?>" required>

<label>Kategori</label>
<input type="text" name="kategori"
value="<?= $row['kategori']; ?>" required>

<label>Jumlah</label>
<input type="number" name="jumlah"
value="<?= $row['jumlah']; ?>" required>

<label>Satuan</label>
<input type="text" name="satuan"
value="<?= $row['satuan']; ?>" required>

<label>Tanggal Input</label>
<input type="date" name="tanggal_input"
value="<?= $row['tanggal_input']; ?>" required>

<br><br>

<button type="submit">Update Barang</button>
<a href="stock.php">Kembali</a>

</form>

</div>

</body>
</html>