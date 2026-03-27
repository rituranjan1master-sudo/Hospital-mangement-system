<?php
session_start();
include 'db.php';

$id=$_SESSION['id'];

$sql="SELECT * FROM patients WHERE id='$id'";
$result=mysqli_query($conn,$sql);

$row=mysqli_fetch_assoc($result);
?>

<html>

<head>
<link rel="stylesheet" href="style.css">
</head>

<body>

<div class="container">

<h2>Patient Details</h2>

<p><b>Name:</b> <?php echo $row['name']; ?></p>

<p><b>Email:</b> <?php echo $row['email']; ?></p>

<p><b>Age:</b> <?php echo $row['age']; ?></p>

<p><b>Disease:</b> <?php echo $row['disease']; ?></p>

<p><b>Doctor:</b> <?php echo $row['doctor']; ?></p>

<a href="logout.php">Logout</a>

</div>

</body>

</html>