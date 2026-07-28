<?php

	$conn=mysqli_connect("localhost","root","","expense_db");

	if(isset($_POST['change']))
	{
		$user=$_POST['user'];
		$password=$_POST['password'];

		mysqli_query($conn,"UPDATE user
		SET password='$password'
		WHERE email='$user'
		OR mobile='$user'");

		echo "<script>
		alert('Password Changed Successfully');
		window.location='login.html';
		</script>";
	}

?>

<html>
	<head>
		<title>Change Password</title>
		<style>

			*{
				margin:0;
				padding:0;
				box-sizing:border-box;
				font-family:'Segoe UI',sans-serif;
			}

			body{
				background:linear-gradient(135deg,#0f4c81,#00c6ff);
				display:flex;
				justify-content:center;
				align-items:center;
				min-height:100vh;
			}

			.container{
				width:400px;
				background:#fff;
				padding:30px;
				border-radius:20px;
				box-shadow:0 15px 35px rgba(0,0,0,.25);
				animation:fadeInUp .6s ease-out;
			}

			@keyframes fadeInUp{

				from{
					opacity:0;
					transform:translateY(30px);
				}

				to{
					opacity:1;
					transform:translateY(0);
				}

			}

			h2{
				background:#0d6efd;
				color:#fff;
				text-align:center;
				padding:15px;
				border-radius:12px;
				margin-bottom:25px;
				font-size:28px;
				animation:fadeIn .8s ease;
			}

			@keyframes fadeIn{

				from{
					opacity:0;
				}

				to{
					opacity:1;
				}

			}

			input[type="text"],
			input[type="password"]{
				width:100%;
				padding:12px;
				border:1px solid #ccc;
				border-radius:10px;
				font-size:16px;
				outline:none;
				transition:all .3s ease;
			}

			input[type="text"]:focus,
			input[type="password"]:focus{
				border-color:#0d6efd;
				box-shadow:0 8px 18px rgba(13,110,253,.2);
				transform:translateY(-2px);
			}

			input[type="submit"]{
				width:100%;
				margin-top:10px;
				padding:12px;
				background:#198754;
				color:#fff;
				border:none;
				border-radius:10px;
				font-size:18px;
				font-weight:bold;
				cursor:pointer;
				transition:all .3s ease;
			}

			input[type="submit"]:hover{
				background:#157347;
				transform:translateY(-3px);
				box-shadow:0 10px 20px rgba(0,0,0,.25);
			}

			input[type="submit"]:active{
				transform:scale(.98);
			}

		</style>
	</head>

		<body>

			<div class="container">

			<h2>Change Password</h2>

			<form method="POST">

				<input type="text"
				name="user"
				placeholder="Enter Email or Mobile">

				<br><br>

				<input type="password"
				name="password"
				placeholder="New Password">

				<br><br>

				<input type="submit"
				name="change"
				value="Change Password">

			</form>

			</div>

		</body>

</html>