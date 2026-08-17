<?php
    session_start();

    if(!isset($_SESSION['username']))
    {
        header("Location: login.html");
        exit();
    }
?>
<html>
	<head>
		<title>Dashboard</title>
		<style>
			*{
				margin:0;
				padding:0;
				box-sizing:border-box;
				font-family:Arial,sans-serif;
			}

			body{
				background:linear-gradient(135deg,#4facfe,#00f2fe);
				display:flex;
				justify-content:center;
				align-items:center;
				height:100vh;
			}

			.container{
				width:420px;
				background:#fff;
				padding:40px;
				border-radius:20px;
				text-align:center;
				box-shadow:0 15px 40px rgba(0,0,0,0.25);
				animation:fadeInUp .6s ease-out;
			}

			@keyframes fadeInUp{
				from{opacity:0; transform:translateY(30px);}
				to{opacity:1; transform:translateY(0);}
			}

			h1{
				color:#222;
				margin-bottom:20px;
				font-size:34px;
				animation:fadeIn .8s ease;
			}

			@keyframes fadeIn{
				from{opacity:0;}
				to{opacity:1;}
			}

			#datetime{
				font-size:18px;
				font-weight:bold;
				color:#333;
				margin-bottom:25px;
			}

			a{
				display:block;
				width:100%;
				padding:15px;
				margin:15px 0;
				text-decoration:none;
				color:#fff;
				font-size:20px;
				font-weight:bold;
				border-radius:12px;
				transition:.3s;
				opacity:0;
				animation:linkIn .5s ease forwards;
			}

			@keyframes linkIn{
				from{opacity:0; transform:translateX(-20px);}
				to{opacity:1; transform:translateX(0);}
			}

			.profile{background:#6f42c1; animation-delay:.15s;}
			.add{background:#0d6efd; animation-delay:.3s;}
			.view{background:#198754; animation-delay:.45s;}
			.logout{background:#dc3545; animation-delay:.6s;}

			a:hover{
				transform:translateY(-4px);
				box-shadow:0 10px 20px rgba(0,0,0,.2);
			}
		</style>
	</head>
	<body>
		<div class="container">
			<h1>💰 Expense Management System</h1>
			<div id="datetime"></div>
			<a href="profile.php" class="profile">👤 My Profile</a>
			<a href="addexpense.html" class="add">➕ Add Expense</a>
			<a href="viewexpense.php" class="view">📋 View Expense</a>
			<a href="logout.php" class="logout">🚪 Logout</a>
		</div>

			<script>
				function updateDateTime() {
					const now = new Date();
					const date = now.toLocaleDateString("en-GB"); 
					const time = now.toLocaleTimeString("en-US"); 
					document.getElementById("datetime").innerHTML = date + " " + time;
				}
				setInterval(updateDateTime, 1000);
				updateDateTime();
			</script>
	</body>
</html>
