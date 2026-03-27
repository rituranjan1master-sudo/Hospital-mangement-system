<?php
session_start();
include 'db.php';

if(isset($_POST['login']))
{

$email=$_POST['email'];
$password=$_POST['password'];

$sql="SELECT * FROM patients WHERE email='$email' AND password='$password'";

$result=mysqli_query($conn,$sql);

if(mysqli_num_rows($result)==1)
{

$row=mysqli_fetch_assoc($result);

$_SESSION['id']=$row['id'];

header("Location:dashboard.php");

}
else
{
echo "Invalid Login";
}

}
?>

<html>

<head>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Patient Login</h2>

<form method="post">

<input type="email" name="email" placeholder="Email">

<input type="password" name="password" placeholder="Password">

<button name="login">Login</button>

</form>

</div>

</body>

</html>