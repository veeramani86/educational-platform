<?php

$conn = mysqli_connect("localhost","root","","my__project");

if(isset($_POST['submit']))
{
  $name = $_POST['name'];
  $mobile = $_POST['mobile'];
  $password = $_POST['password'];

  $sql = "INSERT INTO users (name, mobile, password)
          VALUES ('$name','$mobile','$password')";

  mysqli_query($conn,$sql);
}
?>

<form method="POST">

<input type="text" name="name" placeholder="Name" required><br><br>

<input type="text" name="mobile" placeholder="Mobile" required><br><br>

<input type="password" name="password" placeholder="Password" required><br><br>

<button type="submit" name="submit">Register</button>

</form>