<?php
include 'db.php';

if(isset($_POST['register']))
{

$name=$_POST['name'];
$email=$_POST['email'];
$password=$_POST['password'];
$age=$_POST['age'];
$disease=$_POST['disease'];
$doctor=$_POST['doctor'];

$sql="INSERT INTO patients(name,email,password,age,disease,doctor)
VALUES('$name','$email','$password','$age','$disease','$doctor')";

mysqli_query($conn,$sql);

echo "Registration Successful";
}
?>

<html>

<head>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Patient Register</h2>

<form method="post">

<input type="text" name="name" placeholder="Name" required>

<input type="email" name="email" placeholder="Email" required>

<input type="password" name="password" placeholder="Password" required>

<input type="number" name="age" placeholder="Age">

<input type="text" name="disease" placeholder="Disease">

<input type="text" name="doctor" placeholder="Doctor">

<button name="register">Register</button>

</form>

</div>

</body>
</html>