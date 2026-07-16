<?php

include "koneksi.php";

$id=$_POST['id'];
$nama=$_POST['nama'];
$username=$_POST['username'];
$password=$_POST['password'];
$email=$_POST['email'];

mysqli_query($conn,"UPDATE users SET

nama='$nama',
username='$username',
password='$password',
email='$email'

WHERE id='$id'");

header("location:tampil.php");

?>