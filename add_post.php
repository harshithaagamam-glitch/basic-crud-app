<?php
include 'db.php';

if(isset($_POST['save'])){

$title=$_POST['title'];
$content=$_POST['content'];

mysqli_query($conn,
"INSERT INTO posts(title,content)
VALUES('$title','$content')");

header("location:index.php");
}
?>

<link rel="stylesheet" href="css/style.css">

<div class="container">

<h2>Add Post</h2>

<form method="POST">

<input type="text" name="title" required>

<textarea name="content"></textarea>

<button name="save">Save</button>

</form>

</div>