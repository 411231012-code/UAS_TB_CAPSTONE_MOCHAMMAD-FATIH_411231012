<?php

include "koneksi.php";

if(!isset($_GET['id'])){
    header("Location: stock.php");
    exit;
}

$id = $_GET['id'];

$query = mysqli_query($conn,"DELETE FROM tb_barang WHERE id_barang='$id'");

if($query){

echo "<script>
alert('Data berhasil dihapus');
window.location='stock.php';
</script>";

}else{

echo "<script>
alert('Data gagal dihapus');
window.location='stock.php';
</script>";

}

?>