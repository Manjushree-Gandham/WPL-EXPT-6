<?php
include 'config.php';

$id = $_POST['id'];
$name = $_POST['name'];
$email = $_POST['email'];
$age = $_POST['age'];

$sql = "UPDATE students 
        SET name='$name', email='$email', age='$age' 
        WHERE id=$id";

mysqli_query($conn, $sql);

header("Location: index.php");
?>