<?php
session_start();
include "koneksi.php";

if(!isset($_SESSION['username'])){
    header("location:login.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Data User</title>
</head>

<body>

<h2>DATA USER</h2>

<a href="dashboard.php">Dashboard</a> |
<a href="tambah.php">Tambah Data</a> |
<a href="logout.php">Logout</a>

<br><br>

<table border="1" cellpadding="10">

<tr>
<th>No</th>
<th>Nama</th>
<th>Username</th>
<th>Email</th>
<th>Aksi</th>
</tr>

<?php

$no=1;

$data=mysqli_query($conn,"SELECT * FROM users");

while($d=mysqli_fetch_array($data)){

?>

<tr>

<td><?php echo $no++; ?></td>

<td><?php echo $d['nama']; ?></td>

<td><?php echo $d['username']; ?></td>

<td><?php echo $d['email']; ?></td>

<td>

<a href="edit.php?id=<?php echo $d['id']; ?>">Edit</a>

|

<a href="hapus.php?id=<?php echo $d['id']; ?>">Hapus</a>

</td>

</tr>

<?php
}
?>

</table>

</body>
</html>