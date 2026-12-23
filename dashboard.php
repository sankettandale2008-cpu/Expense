<?php
	session_start();

	if(!isset($_SESSION['username']) || !isset($_SESSION['user_id'])){
		header("Location: login.html");
		exit();
	}

	$conn=mysqli_connect("localhost","root","","expense_db");
	if(!$conn) die("Database connection failed!");

	$user_id=(int)$_SESSION['user_id'];
	$username=htmlspecialchars($_SESSION['username']);
	$initial=strtoupper(substr($_SESSION['username'],0,1));

	$q=mysqli_query($conn,"SELECT SUM(amount) AS total,
	SUM(CASE WHEN MONTH(edate)=MONTH(CURDATE()) AND YEAR(edate)=YEAR(CURDATE()) THEN amount ELSE 0 END) AS monthly,
	COUNT(*) AS records FROM expense WHERE user_id=$user_id");

	$data=mysqli_fetch_assoc($q);
	$total=$data['total'] ?? 0;
	$monthly=$data['monthly'] ?? 0;
	$records=$data['records'] ?? 0;
?>

<!DOCTYPE html>
	<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width,initial-scale=1">
		<title>Dashboard | Expense Manager</title>

		<style>
			*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Arial,sans-serif}
			body{background:linear-gradient(135deg,#eaf4ff,#f5f8ff,#e5f7ff);color:#172b4d;min-height:100vh}
			.layout{display:flex;min-height:100vh}
			.sidebar{width:245px;padding:25px 17px;background:linear-gradient(180deg,#103f70,#075a99,#064577);color:white;position:fixed;top:0;bottom:0;display:flex;flex-direction:column;box-shadow:5px 0 25px #12345618;z-index:5}
			.brand{display:flex;align-items:center;gap:12px;padding:5px 7px 25px;border-bottom:1px solid #ffffff25}
			.brand-icon{width:43px;height:43px;display:grid;place-items:center;border-radius:13px;background:linear-gradient(135deg,#36b7ff,#1269f5);font-size:23px;flex-shrink:0}
			.brand h2{font-size:16px}.brand p{font-size:10px;color:#c6e6ff;margin-top:5px}
			.nav-title{font-size:10px;letter-spacing:1.5px;color:#a7c9e9;margin:28px 10px 13px}
			.nav-link{display:flex;align-items:center;gap:12px;padding:13px;margin-bottom:8px;color:#dceeff;text-decoration:none;border-radius:10px;font-size:13px;transition:.25s}
			.nav-link span{font-size:19px}
			.nav-link:hover,.nav-link.active{background:linear-gradient(100deg,#1678ed,#248ff0);color:white;transform:translateX(3px)}
			.sidebar-bottom{margin-top:auto;border-top:1px solid #ffffff25;padding-top:17px}
			.user-mini{display:flex;align-items:center;gap:10px;margin-bottom:15px;overflow-wrap:anywhere}
			.avatar{width:40px;height:40px;flex-shrink:0;display:grid;place-items:center;border-radius:50%;background:#d7edff;color:#075a99;font-weight:bold}
			.user-mini h4{font-size:12px}.user-mini p{font-size:10px;color:#b9dcf8;margin-top:4px}
			.logout{background:#ffffff15}.logout:hover{background:#dc3545}
			.main{flex:1;min-width:0;margin-left:245px;padding:30px}
			.topbar{display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:27px}
			.topbar h1{font-size:27px;color:#153b65}.topbar p{font-size:12px;color:#8190a5;margin-top:7px}
			.date-card{background:white;padding:12px 16px;border:1px solid #e3ebf5;border-radius:12px;text-align:right;box-shadow:0 5px 20px #1e467808}
			.date-card p{font-size:10px;margin-bottom:5px}.date-card strong{font-size:12px;color:#1269f5}
			.welcome{padding:28px;border-radius:20px;background:linear-gradient(110deg,#105a9e,#127de1,#36b6ef);color:white;display:flex;justify-content:space-between;align-items:center;gap:15px;margin-bottom:28px;box-shadow:0 12px 30px #1269f52e;position:relative;overflow:hidden}
			.welcome:after{content:"";position:absolute;width:190px;height:190px;right:30px;top:-120px;border:25px solid #ffffff15;border-radius:50%}
			.welcome h2{font-size:23px;margin-bottom:10px}.welcome p{font-size:12px;line-height:1.8;color:#e0f2ff}.welcome-icon{font-size:55px;z-index:1}
			.heading{display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin:25px 0 16px}
			.heading h2{font-size:18px;color:#173e67}.heading p{font-size:11px;color:#8a99ad}
			.cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:17px}
			.card{background:white;padding:22px;border:1px solid #e7edf5;border-radius:16px;box-shadow:0 7px 22px #1f44700d;transition:.25s;min-width:0}
			.card:hover{transform:translateY(-4px);box-shadow:0 12px 25px #1f447018}
			.card-icon{width:45px;height:45px;display:grid;place-items:center;border-radius:13px;font-size:22px;margin-bottom:20px}
			.blue{background:#e4efff}.green{background:#dff8ed}.purple{background:#eee7ff}
			.card-label{font-size:12px;color:#8794a8;margin-bottom:9px}
			.card-value{font-size:23px;font-weight:750;color:#193b61;overflow-wrap:anywhere}
			.card-note{font-size:10px;color:#8492a6;margin-top:10px}
			.actions{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:17px}
			.action-card{display:flex;align-items:center;gap:15px;padding:20px;background:white;border:1px solid #e7edf5;border-radius:16px;text-decoration:none;transition:.25s;min-width:0}
			.action-card:hover{transform:translateY(-3px);border-color:#b7d6ff;box-shadow:0 10px 25px #1f447015}
			.action-icon{width:48px;height:48px;flex-shrink:0;display:grid;place-items:center;border-radius:14px;font-size:23px}
			.action-card h3{font-size:13px;color:#234566;margin-bottom:6px}
			.action-card p{font-size:11px;color:#8a99ad;line-height:1.6}
			.arrow{margin-left:auto;color:#1269f5;font-size:23px}
			.footer{text-align:center;padding:30px 0 5px;color:#8a99ad;font-size:10px}
			@media(max-width:1050px){.main{padding:25px 20px}.cards{grid-template-columns:repeat(2,minmax(0,1fr))}}
			@media(max-width:700px){
			.sidebar{width:70px;padding:20px 9px;align-items:center}
			.brand{padding:0 0 22px;border:0}
			.brand-text,.nav-title,.link-text,.user-info{display:none}
			.nav-link{width:48px;height:48px;justify-content:center;padding:0}
			.sidebar-bottom{width:100%}.user-mini{justify-content:center}
			.main{margin-left:70px;padding:20px 13px}
			.topbar h1{font-size:22px}.date-card{padding:9px}
			.welcome{padding:22px 17px}.welcome h2{font-size:19px}.welcome-icon{font-size:37px}
			.cards,.actions{grid-template-columns:1fr}
			}
			@media(max-width:400px){.date-card,.welcome-icon{display:none}.main{padding:17px 10px}.welcome h2{font-size:17px}}
			@media(prefers-reduced-motion:reduce){*,*:before,*:after{animation:none!important;transition:none!important}}
		</style>
	</head>

	<body>
		<div class="layout">

		<aside class="sidebar">
			<div class="brand">
				<div class="brand-icon">💰</div>
				<div class="brand-text"><h2>Expense Manager</h2><p>PERSONAL FINANCE</p></div>
			</div>

			<div class="nav-title">MAIN MENU</div>
			<a href="dashboard.php" class="nav-link active"><span>⌂</span><span class="link-text">Dashboard</span></a>
			<a href="addexpense.html" class="nav-link"><span>＋</span><span class="link-text">Add Expense</span></a>
			<a href="viewexpense.php" class="nav-link"><span>▤</span><span class="link-text">View Expenses</span></a>
			<a href="profile.php" class="nav-link"><span>♙</span><span class="link-text">My Profile</span></a>

			<div class="sidebar-bottom">
				<div class="user-mini">
					<div class="avatar"><?php echo $initial; ?></div>
					<div class="user-info"><h4><?php echo $username; ?></h4><p>Personal Account</p></div>
				</div>
				<a href="logout.php" class="nav-link logout"><span>⇥</span><span class="link-text">Logout</span></a>
			</div>
		</aside>

		<main class="main">
			<header class="topbar">
				<div><h1>Dashboard</h1><p>Manage your money. Understand your spending.</p></div>
				<div class="date-card"><p>Current Date & Time</p><strong id="datetime"></strong></div>
			</header>

			<section class="welcome">
				<div><h2>Welcome back, <?php echo $username; ?>! 👋</h2><p>Track your expenses and stay in control<br>of your financial goals.</p></div>
				<div class="welcome-icon">📊</div>
			</section>

			<div class="heading"><h2>Expense Overview</h2><p>Your financial summary</p></div>

			<section class="cards">
				<div class="card"><div class="card-icon blue">💳</div><p class="card-label">Total Expenses</p><div class="card-value">₹<?php echo number_format((float)$total,2); ?></div><p class="card-note">All recorded expenses</p></div>
				<div class="card"><div class="card-icon green">📅</div><p class="card-label">This Month</p><div class="card-value">₹<?php echo number_format((float)$monthly,2); ?></div><p class="card-note">Expenses recorded this month</p></div>
				<div class="card"><div class="card-icon purple">📋</div><p class="card-label">Total Records</p><div class="card-value"><?php echo (int)$records; ?></div><p class="card-note">Entries in your account</p></div>
			</section>

			<div class="heading"><h2>Quick Actions</h2><p>Choose an action</p></div>

			<section class="actions">
				<a href="addexpense.html" class="action-card"><div class="action-icon blue">＋</div><div><h3>Add New Expense</h3><p>Record a new payment or expense.</p></div><span class="arrow">›</span></a>
				<a href="viewexpense.php" class="action-card"><div class="action-icon green">▤</div><div><h3>View Expenses</h3><p>Review your expense records.</p></div><span class="arrow">›</span></a>
				<a href="profile.php" class="action-card"><div class="action-icon purple">♙</div><div><h3>My Profile</h3><p>View your account information.</p></div><span class="arrow">›</span></a>
				<a href="logout.php" class="action-card"><div class="action-icon" style="background:#ffe7e7">⇥</div><div><h3>Logout</h3><p>Securely end your session.</p></div><span class="arrow">›</span></a>
			</section>

			<footer class="footer">Expense Management System · Personal Finance Dashboard</footer>
		</main>

		</div>

		<script>
			function updateDateTime(){
				let now=new Date();
				document.getElementById("datetime").textContent=
					now.toLocaleDateString("en-GB")+" · "+now.toLocaleTimeString("en-IN");
			}
			updateDateTime();
			setInterval(updateDateTime,1000);
		</script>

	</body>
</html>