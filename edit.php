<?php

include "koneksi.php";

$id=$_GET['id'];

$data=mysqli_query($conn,"SELECT * FROM users WHERE id='$id'");

$d=mysqli_fetch_array($data);

?>

<!DOCTYPE html>

<html>

<head>

<title>Edit User</title>

</head>

<body>

<h2>EDIT USER</h2>

<form action="update.php" method="POST">

<input type="hidden" name="id" value="<?php echo $d['id']; ?>">

Nama <br>

<input type="text" name="nama" value="<?php echo $d['nama']; ?>"><br><br>

Username <br>

<input type="text" name="username" value="<?php echo $d['username']; ?>"><br><br>

Password <br>

<input type="text" name="password" value="<?php echo $d['password']; ?>"><br><br>

Email <br>

<input type="email" name="email" value="<?php echo $d['email']; ?>"><br><br>

<input type="submit" value="Update">

</form>

</body>

</html>