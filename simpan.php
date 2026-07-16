<?php

include "koneksi.php";

$nama=$_POST['nama'];
$username=$_POST['username'];
$password=$_POST['password'];
$email=$_POST['email'];

mysqli_query($conn,"INSERT INTO users VALUES('','$nama','$username','$password','$email')");

header("location:tampil.php");

?>