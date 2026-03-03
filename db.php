<?php
$conn = new mysqli("localhost","root","","my__project");

if($conn->connect_error){
die("Connection failed");
}
?>