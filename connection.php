<?php
$con = mysqli_connect("localhost","root","","eproject23");

// Check connection
if(!$con){
    die("Database connection failed: " . mysqli_connect_error());
}
?>