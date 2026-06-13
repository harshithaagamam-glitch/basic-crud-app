<?php
session_start();
include 'db.php';

if(isset($_POST['login'])){

$username=$_POST['username'];
$password=$_POST['password'];

$result=mysqli_query($conn,
"SELECT * FROM users WHERE username='$username'");

$user=mysqli_fetch_assoc($result);

if(password_verify($password,$user['password'])){

$_SESSION['user']=$username;

header("location:dashboard.php");

}
}
?>

<link rel="stylesheet" href="css/style.css">

<div class="container">

<h2>Login</h2>

<form method="POST">

<input type="text" name="username" required>

<input type="password" name="password" required>

<button name="login">Login</button>

</form>

</div>