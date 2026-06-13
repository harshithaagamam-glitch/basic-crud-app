<?php
include 'db.php';

$id=$_GET['id'];

$data=mysqli_query($conn,
"SELECT * FROM posts WHERE id=$id");

$row=mysqli_fetch_assoc($data);

if(isset($_POST['update'])){

$title=$_POST['title'];
$content=$_POST['content'];

mysqli_query($conn,
"UPDATE posts SET
title='$title',
content='$content'
WHERE id=$id");

header("location:index.php");
}
?>

<link rel="stylesheet" href="css/style.css">

<div class="container">

<form method="POST">

<input type="text" name="title"
value="<?php echo $row['title']; ?>">

<textarea name="content"><?php echo $row['content']; ?></textarea>

<button name="update">Update</button>

</form>

</div>