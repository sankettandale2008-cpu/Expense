<?php
	session_start();

	$conn=mysqli_connect("localhost","root","","expense_db");

	$message="";
	$type="";

	if(isset($_POST['change']))
	{
		$email=$_POST['email'];
		$mobile=$_POST['mobile'];
		$password=$_POST['password'];
		$cpassword=$_POST['cpassword'];

		if($password!=$cpassword)
		{
			$message="Passwords do not match!";
			$type="error";
		}
		else if(strlen($password)<8)
		{
			$message="Password must contain at least 8 characters!";
			$type="error";
		}
		else
		{
			$stmt=mysqli_prepare($conn,"SELECT id FROM user WHERE email=? AND mobile=?");
			mysqli_stmt_bind_param($stmt,"ss",$email,$mobile);
			mysqli_stmt_execute($stmt);
			$result=mysqli_stmt_get_result($stmt);

			if(mysqli_num_rows($result)>0)
			{
				$user=mysqli_fetch_assoc($result);
				$id=$user['id'];
				$hash=password_hash($password,PASSWORD_DEFAULT);

				$stmt=mysqli_prepare($conn,"UPDATE user SET password=? WHERE id=?");
				mysqli_stmt_bind_param($stmt,"si",$hash,$id);

				if(mysqli_stmt_execute($stmt))
				{
					$message="Password changed successfully!";
					$type="success";
				}
				else
				{
					$message="Unable to change password.";
					$type="error";
				}
			}
			else
			{
				$message="Email and mobile number do not match!";
				$type="error";
			}
		}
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
				min-height:100vh;
				background:linear-gradient(135deg,#0f4c81,#5265f5,#8057e8);
				display:flex;
				justify-content:center;
				align-items:center;
				padding:20px;
			}

			.container{
				width:100%;
				max-width:420px;
				background:white;
				padding:35px;
				border-radius:20px;
				box-shadow:0 15px 40px rgba(0,0,0,.2);
			}

			h2{
				text-align:center;
				color:#17233b;
				margin-bottom:10px;
			}

			p{
				text-align:center;
				color:#8490a5;
				font-size:13px;
				margin-bottom:25px;
			}

			label{
				display:block;
				margin:15px 0 7px;
				font-size:13px;
				font-weight:bold;
				color:#344054;
			}

			input{
				width:100%;
				padding:13px;
				border:1px solid #dce3ef;
				border-radius:10px;
				outline:none;
			}

			input:focus{
				border-color:#5265f5;
				box-shadow:0 0 0 3px #5265f520;
			}

			button{
				width:100%;
				padding:13px;
				margin-top:22px;
				border:none;
				border-radius:10px;
				background:linear-gradient(135deg,#5265f5,#8057e8);
				color:white;
				font-weight:bold;
				cursor:pointer;
			}

			button:hover{
				opacity:.9;
			}

			.message{
				padding:12px;
				margin-bottom:15px;
				border-radius:8px;
				text-align:center;
				font-size:13px;
			}

			.error{
				background:#ffe8e8;
				color:#c62828;
			}

			.success{
				background:#e5f8ed;
				color:#16804a;
			}

			a{
				display:block;
				text-align:center;
				margin-top:20px;
				color:#5265f5;
				text-decoration:none;
				font-size:13px;
			}

			@media(max-width:450px){
				.container{padding:25px}
			}
		</style>
	</head>

	<body>

		<div class="container">

				<h2>🔐 Change Password</h2>
				<p>Verify your details and create a new password.</p>

				<?php if($message!=""){ ?>
					<div class="message <?php echo $type; ?>">
						<?php echo htmlspecialchars($message); ?>
					</div>
				<?php } ?>

				<form method="post">

					<label>Email Address</label>
					<input type="email" name="email" placeholder="Enter registered email" required>

					<label>Mobile Number</label>
					<input type="tel" name="mobile" placeholder="Enter registered mobile" required>

					<label>New Password</label>
					<input type="password" name="password" placeholder="Minimum 8 characters" minlength="8" required>

					<label>Confirm Password</label>
					<input type="password" name="cpassword" placeholder="Confirm new password" minlength="8" required>

					<button type="submit" name="change">Change Password</button>

				</form>

				<a href="login.html">← Back to Login</a>

		</div>

	</body>
</html>
