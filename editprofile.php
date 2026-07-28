<?php

	$conn=mysqli_connect("localhost","root","","expense_db");

	$result=mysqli_query($conn,"SELECT * FROM user LIMIT 1");
	$row=mysqli_fetch_assoc($result);

?>

<html>
	<head>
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
				width:450px;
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
				font-size:30px;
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

			label{
				display:block;
				font-size:17px;
				font-weight:bold;
				margin-top:15px;
				margin-bottom:8px;
				color:#333;
			}

			input{
				width:100%;
				padding:12px;
				border:1px solid #ccc;
				border-radius:10px;
				font-size:16px;
				outline:none;
				transition:all .3s ease;
			}

			input:focus{
				border-color:#0d6efd;
				box-shadow:0 8px 18px rgba(13,110,253,.2);
				transform:translateY(-2px);
			}

			input[type="submit"]{
				margin-top:25px;
				background:#198754;
				color:#fff;
				border:none;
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

			a{
				display:block;
				text-align:center;
				margin-top:18px;
				text-decoration:none;
				background:#0d6efd;
				color:#fff;
				padding:12px;
				border-radius:10px;
				font-weight:bold;
				transition:all .3s ease;
			}

			a:hover{
				background:#0b5ed7;
				transform:translateY(-3px);
				box-shadow:0 10px 20px rgba(0,0,0,.2);
			}
		</style>
	</head>
	<body>
		<div class="container">

			<h2>Edit Profile</h2>

			<form action="updateprofile.php" method="post">

					<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

					Full Name :
					<input type="text" name="fullname" value="<?php echo $row['fullname']; ?>"><br><br>

					Email :
					<input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>

					Mobile :
					<input type="text" name="mobile" value="<?php echo $row['mobile']; ?>"><br><br>

					Username :
					<input type="text" name="username" value="<?php echo $row['username']; ?>"><br><br>

					<input type="submit" value="Update Profile">

			</form>

			<a href="changepassword.php">Change Password</a>
		</div>
	</body>
</html>