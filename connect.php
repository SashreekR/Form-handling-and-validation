<?php
$con =mysqli_connect('localhost','root','','validation_form');
if(!$con){
    die("connection failed".mysqli_connect_error());
}
//mysqli_close($con); close connection
?>

