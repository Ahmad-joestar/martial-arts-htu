<?php
// $con=mysqli_connect('sql209.infinityfree.com','if0_40927112','0JDFRU3O0b','if0_40927112_martial_arts');
$con=mysqli_connect('localhost','root','','martial_arts');

if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
mysqli_set_charset($con, "utf8mb4");
?>