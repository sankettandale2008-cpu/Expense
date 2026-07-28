<?php

	$conn=mysqli_connect("localhost","root","","expense_db");

	$id=$_POST['id'];
	$fullname=$_POST['fullname'];
	$email=$_POST['email'];
	$mobile=$_POST['mobile'];
	$username=$_POST['username'];

	mysqli_query($conn,"UPDATE user SET
	fullname='$fullname',
	email='$email',
	mobile='$mobile',
	username='$username'
	WHERE id=$id");

	header("Location:profile.php");

?>