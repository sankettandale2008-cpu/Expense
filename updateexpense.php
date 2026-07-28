<?php

	$conn=mysqli_connect("localhost","root","","expense_db");

	$id=$_POST['id'];
	$ename=$_POST['ename'];
	$amount=$_POST['amount'];
	$category=$_POST['category'];
	$edate=$_POST['edate'];

	mysqli_query($conn,"UPDATE expense SET
	ename='$ename',
	amount='$amount',
	category='$category',
	edate='$edate'
	WHERE id=$id");

	header("Location:viewexpense.php");

?>