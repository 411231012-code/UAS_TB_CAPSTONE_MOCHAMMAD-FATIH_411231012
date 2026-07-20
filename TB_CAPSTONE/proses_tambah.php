<?php

include "koneksi.php";


$nama_barang = $_POST['nama_barang'];
$kategori = $_POST['kategori'];
$jumlah = $_POST['jumlah'];



$query = mysqli_query($conn,

"INSERT INTO tb_barang
(nama_barang,kategori,jumlah)

VALUES

('$nama_barang','$kategori','$jumlah')"

);



if($query){

    echo "
    <script>
    alert('Data berhasil ditambahkan');
    window.location='stock.php';
    </script>
    ";

}else{

    echo "
    <script>
    alert('Data gagal ditambahkan');
    window.history.back();
    </script>
    ";

}


?>