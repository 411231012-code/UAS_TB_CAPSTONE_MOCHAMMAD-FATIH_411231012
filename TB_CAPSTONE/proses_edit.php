<?php

include "koneksi.php";


$id = $_POST['id'];
$nama_barang = $_POST['nama_barang'];
$kategori = $_POST['kategori'];
$jumlah = $_POST['jumlah'];



$query = mysqli_query($conn,


"UPDATE tb_barang SET

nama_barang='$nama_barang',
kategori='$kategori',
jumlah='$jumlah'


WHERE id='$id'"

);



if($query){

echo "

<script>

alert('Data berhasil diupdate');

window.location='stock.php';

</script>

";


}else{


echo "

<script>

alert('Data gagal diupdate');

window.history.back();

</script>

";


}


?>