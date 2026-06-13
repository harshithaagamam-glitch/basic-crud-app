<?php
session_start();

if(!isset($_SESSION['user'])){
header("location:login.php");
}
?>

<link rel="stylesheet" href="css/style.css">

<div class="container">

<h1>Dashboard</h1>

<h3>Welcome <?php echo $_SESSION['user']; ?></h3>

<a href="add_post.php">Add New Post</a>

<br><br>

<a href="index.php">View Posts</a>

<br><br>

<a href="logout.php">Logout</a>

</div>