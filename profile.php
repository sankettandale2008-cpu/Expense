<?php
$conn=mysqli_connect("localhost","root","","expense_db");

$result=mysqli_query($conn,"SELECT * FROM user LIMIT 1");
$row=mysqli_fetch_assoc($result);
?>

<html>
	<head>
		<title>Profile</title>
		<style>

			*{
				margin:0;
				padding:0;
				box-sizing:border-box;
				font-family:'Segoe UI',sans-serif;
			}

			body{
				background:linear-gradient(135deg,#0047FF,#00C6FF);
				display:flex;
				justify-content:center;
				align-items:center;
				min-height:100vh;
			}

			.container{
				width:650px;
				background:#fff;
				padding:35px;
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
				background:#0047FF;
				color:white;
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

			table{
				width:100%;
				border-collapse:collapse;
				margin-bottom:25px;
			}

			table td{
				padding:16px;
				border:1px solid #ddd;
				font-size:17px;
			}

			table td:first-child{
				width:35%;
				font-weight:bold;
				color:#0047FF;
				background:#f8f9fa;
			}

			table tr{
				animation:rowIn .4s ease-out both;
			}

			table tr:nth-child(1){ animation-delay:.1s; }
			table tr:nth-child(2){ animation-delay:.2s; }
			table tr:nth-child(3){ animation-delay:.3s; }
			table tr:nth-child(4){ animation-delay:.4s; }

			@keyframes rowIn{

				from{
					opacity:0;
					transform:translateX(-15px);
				}

				to{
					opacity:1;
					transform:translateX(0);
				}

			}

			table tr:hover{
				background:#f1f7ff;
				transition:background .25s ease;
			}

			a{
				display:block;
				width:100%;
				text-align:center;
				text-decoration:none;
				color:white;
				padding:14px;
				border-radius:8px;
				font-size:17px;
				font-weight:bold;
				margin-top:15px;
				transition:.3s;
			}

			a:hover{
				transform:translateY(-3px);
				box-shadow:0 10px 20px rgba(0,0,0,.2);
			}

			a:active{
				transform:scale(.98);
			}

			a:first-of-type{
				background:#28a745;
			}

			a.change-password{
				background:#fd7e14;
			}

			a:last-of-type{
				background:#0047FF;
			}

			a:first-of-type:hover{
				background:#218838;
			}

			a.change-password:hover{
				background:#dc6a02;
			}

			a:last-of-type:hover{
				background:#0032b8;
			}

		</style>
	</head>

	<body>
		<div class="container">

		<h2>User Profile</h2>

		<table border="1" cellpadding="10">
			<tr>
			<td>Full Name</td>
			<td><?php echo $row['fullname']; ?></td>
			</tr>

			<tr>
			<td>Email</td>
			<td><?php echo $row['email']; ?></td>
			</tr>

			<tr>
			<td>Mobile</td>
			<td><?php echo $row['mobile']; ?></td>
			</tr>

			<tr>
			<td>Username</td>
			<td><?php echo $row['username']; ?></td>
			</tr>

		</table>

		<br>
		<a href="editprofile.php">Edit Profile</a>
		<a href="dashboard.php">Back to Dashboard</a>
		</div>
	</body>
</html>