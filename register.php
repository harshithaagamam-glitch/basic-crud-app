<?php
include 'db.php';

if(isset($_POST['register'])){

$username=$_POST['username'];

$password=password_hash($_POST['password'],PASSWORD_DEFAULT);

mysqli_query($conn,"INSERT INTO users(username,password)
VALUES('$username','$password')");

header("location:login.php");
}
?>

<link rel="stylesheet" href="css/style.css">

<div class="container">
<h2>Register</h2>

<form method="POST">

<input type="text" name="username" placeholder="Username" required>

<input type="password" name="password" placeholder="Password" required>

<button name="register">Register</button>

</form>

</div>