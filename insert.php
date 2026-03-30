<?php
include 'config.php';

$name = $_POST['name'];
$email = $_POST['email'];
$age = $_POST['age'];

$sql = "INSERT INTO students (name, email, age) 
        VALUES ('$name', '$email', '$age')";

mysqli_query($conn, $sql);

header("Location: index.php");
?>