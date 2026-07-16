<?php
session_start();

if(!isset($_SESSION['username'])){
header("location:login.php");
}

?>

<!DOCTYPE html>

<html>

<head>

<title>Dashboard</title>

</head>

<body>

<h2>DASHBOARD</h2>

Selamat Datang

<b>

<?php echo $_SESSION['username']; ?>

</b>

<br><br>

<a href="tampil.php">

Kelola Data User

</a>

<br><br>

<a href="logout.php">

Logout

</a>

</body>

</html>