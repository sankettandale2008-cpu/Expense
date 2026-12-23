<?php
session_start();

$conn=mysqli_connect("localhost","root","","expense_db");

$users=mysqli_query($conn,"SELECT COUNT(*) AS total FROM user");
$u=mysqli_fetch_assoc($users);
$total_users=$u['total'];

$expenses=mysqli_query($conn,"SELECT COUNT(*) AS total FROM expense");
$e=mysqli_fetch_assoc($expenses);
$total_expenses=$e['total'];

$amount=mysqli_query($conn,"SELECT SUM(amount) AS total FROM expense");
$a=mysqli_fetch_assoc($amount);
$total_amount=$a['total'] ?? 0;
?>
<html>
	<head>
		<title>Admin Dashboard</title>
		<style>
			*{
				margin:0;
				padding:0;
				box-sizing:border-box;
				font-family:'Segoe UI',sans-serif;
			}

			body{
				background:linear-gradient(135deg,#0f4c81,#00c6ff);
				min-height:100vh;
			}

			.container{
				width:95%;
				max-width:1200px;
				margin:40px auto;
				background:#fff;
				border-radius:20px;
				box-shadow:0 15px 35px rgba(0,0,0,.25);
				overflow:hidden;
				display:flex;
				min-height:600px;
			}

			.sidebar{
				width:230px;
				background:#0f4c81;
				padding:25px 15px;
				color:white;
			}

			.logo{
				text-align:center;
				font-size:22px;
				font-weight:bold;
				margin-bottom:35px;
				padding-bottom:20px;
				border-bottom:1px solid rgba(255,255,255,.2);
			}

			.sidebar a{
				display:block;
				text-decoration:none;
				color:white;
				padding:13px 15px;
				margin-bottom:10px;
				border-radius:8px;
				font-weight:bold;
			}

			.sidebar a:hover{
				background:#0d6efd;
			}

			.sidebar .active{
				background:#0d6efd;
			}

			.sidebar .logout{
				background:#dc3545;
				margin-top:30px;
			}

			.sidebar .logout:hover{
				background:#bb2d3b;
			}

			.main{
				flex:1;
				background:#f8f9fa;
			}

			.header{
				background:white;
				padding:20px 30px;
				display:flex;
				justify-content:space-between;
				align-items:center;
				border-bottom:1px solid #ddd;
			}

			.header h3{
				color:#333;
				font-size:22px;
			}

			.admin{
				color:#0d6efd;
				font-weight:bold;
			}

			.content{
				padding:30px;
			}

			h2{
				color:#333;
				margin-bottom:25px;
				font-size:30px;
			}

			.summary{
				display:flex;
				gap:20px;
				margin-bottom:30px;
			}

			.card{
				flex:1;
				background:white;
				padding:25px;
				border-radius:15px;
				box-shadow:0 5px 15px rgba(0,0,0,.1);
				border-left:5px solid #0d6efd;
			}

			.card h3{
				color:#555;
				margin-bottom:12px;
			}

			.card p{
				color:#0d6efd;
				font-size:28px;
				font-weight:bold;
			}

			.actions{
				background:white;
				padding:25px;
				border-radius:15px;
				box-shadow:0 5px 15px rgba(0,0,0,.1);
			}

			.actions h3{
				color:#333;
				margin-bottom:20px;
			}

			.buttons{
				display:flex;
				gap:20px;
			}

			.button{
				text-decoration:none;
				color:white;
				padding:13px 25px;
				border-radius:10px;
				font-weight:bold;
				background:#198754;
			}

			.button:hover{
				background:#157347;
			}

			.expenses{
				background:#0d6efd;
			}

			.expenses:hover{
				background:#0b5ed7;
			}
		</style>
	</head>
	<body>
		<div class="container">

			<div class="sidebar">
				<div class="logo">
					Expense<br>Management<br>System
				</div>

				<a href="admindashboard.php" class="active">🏠 Dashboard</a>
				<a href="viewusers.php">👥 Users</a>
				<a href="adminexpenses.php">💰 Expenses</a>
				<a href="adminlogout.php" class="logout">🚪 Logout</a>
			</div>

			<div class="main">

				<div class="header">
					<h3>Admin Dashboard</h3>
					<div class="admin">👤 Welcome, Admin</div>
				</div>

				<div class="content">

					<h2>Dashboard</h2>

					<div class="summary">

						<div class="card">
							<h3>Total Users</h3>
							<p><?php echo $total_users; ?></p>
						</div>

						<div class="card">
							<h3>Total Expenses</h3>
							<p><?php echo $total_expenses; ?></p>
						</div>

						<div class="card">
							<h3>Total Amount</h3>
							<p>₹<?php echo number_format($total_amount,2); ?></p>
						</div>

					</div>

					<div class="actions">

						<h3>Quick Actions</h3>

						<div class="buttons">
							<a href="viewusers.php" class="button">👥 View Users</a>
							<a href="adminexpenses.php" class="button expenses">💰 View Expenses</a>
						</div>

					</div>

				</div>
			</div>
		</div>
	</body>
</html>