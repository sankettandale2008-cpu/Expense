<?php

	$conn = mysqli_connect("localhost","root","","expense_db");

	$fullname = $_POST['fullname'];
	$email = $_POST['email'];
	$mobile = $_POST['mobile'];
	$username = $_POST['username'];
	$password = $_POST['password'];

	$check = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");

if(mysqli_num_rows($check) > 0)
{
    echo "<script>
    alert('Email already exists!');
    window.location='register.html';
    </script>";
    exit();
}
	$sql = "INSERT INTO user(fullname,email,mobile,username,password)
	VALUES('$fullname','$email','$mobile','$username','$password')";

	mysqli_query($conn,$sql);

	echo "<script>
	alert('Registration Successful');
	window.location='login.html';
	</script>";

?>