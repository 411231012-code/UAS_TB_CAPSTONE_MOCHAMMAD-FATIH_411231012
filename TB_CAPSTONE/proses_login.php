<?php

session_start();


include "koneksi.php";



$username = $_POST['username'];

$password = $_POST['password'];



$query = mysqli_query(
$conn,
"SELECT * FROM users 
WHERE username='$username'
AND password='$password'"
);



$data = mysqli_fetch_assoc($query);



if($data){


$_SESSION['username'] = $data['username'];

$_SESSION['nama'] = $data['nama_lengkap'];

$_SESSION['role'] = $data['role'];



header("location: home.php");


}

else{


echo "

<script>

alert('Username atau password salah!');

window.location='login.php';

</script>

";


}


?>