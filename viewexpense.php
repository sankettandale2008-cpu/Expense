<?php
	session_start();

	if (!isset($_SESSION['user_id']) || !isset($_SESSION['username'])) {
		header("Location: login.html");
		exit();
	}

	$conn = mysqli_connect("localhost", "root", "", "expense_db");
	if (!$conn) die("Database connection failed");

	$uid = (int)$_SESSION['user_id'];

	if (isset($_POST['set_budget'])) {
		$budget = filter_var($_POST['budget'], FILTER_VALIDATE_FLOAT);
		if ($budget !== false && $budget > 0) {
			setcookie("budget", (string)$budget, time() + 2592000, "/");
			$_COOKIE['budget'] = (string)$budget;
		}
	}

	$budget = max(0, (float)($_COOKIE['budget'] ?? 0));

	$result = mysqli_query($conn, "SELECT * FROM expense WHERE user_id=$uid ORDER BY edate DESC");
	$total = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(amount),0) AS total FROM expense WHERE user_id=$uid"));
	$month = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COALESCE(SUM(amount),0) AS total FROM expense WHERE user_id=$uid AND MONTH(edate)=MONTH(CURDATE()) AND YEAR(edate)=YEAR(CURDATE())"));

	$total_expense = (float)$total['total'];
	$monthly = (float)$month['total'];
	$remaining = $budget - $monthly;
	$percent = $budget > 0 ? min(100, ($monthly / $budget) * 100) : 0;
	$count = mysqli_num_rows($result);

	function e($value) {
		return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
	}
?>
<!DOCTYPE html>
	<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="viewport" content="width=device-width,initial-scale=1">
		<title>My Expenses | Expense Manager</title>

			<style>
			*{box-sizing:border-box;margin:0;padding:0;font-family:Arial,sans-serif}
			body{background:#f1f4ff;color:#193653}
			.layout{display:flex;min-height:100vh}
			.sidebar{width:220px;background:#104b80;color:white;padding:20px 12px;position:fixed;inset:0 auto 0 0;display:flex;flex-direction:column}
			.brand{display:flex;align-items:center;gap:10px;padding:10px 5px 22px;border-bottom:1px solid #ffffff30}
			.brand-icon{background:#287bfa;padding:12px;border-radius:9px;font-size:22px}
			.brand h2{font-size:15px}.brand p{font-size:10px;margin-top:4px;color:#cce4ff}
			.nav-title{font-size:10px;color:#cce4ff;margin:24px 10px 12px}
			.nav-link{display:flex;gap:10px;align-items:center;padding:12px;margin-bottom:6px;border-radius:7px;color:white;text-decoration:none;font-size:13px}
			.nav-link:hover,.nav-link.active{background:#2679e8}
			.nav-link span:first-child{width:22px;text-align:center}
			.sidebar-bottom{margin-top:auto;border-top:1px solid #ffffff30;padding-top:12px}
			.main{margin-left:220px;width:calc(100% - 220px);padding:22px;min-width:0}
			.topbar,.heading,.budget-header,.table-heading{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap}
			.topbar{margin-bottom:20px}.topbar h1{font-size:25px}
			.topbar p,.heading p,.budget-header p,.table-heading p{font-size:12px;color:#788ba2;margin-top:6px}
			.date-card,.card,.budget-box,.table-card{background:white;border:1px solid #e0e8f2;border-radius:10px;padding:16px}
			.date-card{font-size:12px;text-align:right}.date-card span{display:block;color:#788ba2;margin-bottom:5px}
			.date-card strong{color:#1769db}
			.hero{background:linear-gradient(110deg,#105a9e,#1688e5);color:white;border-radius:12px;padding:22px;display:flex;justify-content:space-between;align-items:center;margin-bottom:22px}
			.hero h2{font-size:21px;margin-bottom:7px}.hero p{font-size:12px;line-height:1.6}.hero-icon{font-size:38px}
			.heading{margin:20px 0 12px}.heading h2,.budget-header h2,.table-heading h2{font-size:17px}
			.summary{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px}
			.card-icon{font-size:22px;margin-bottom:12px}
			.card-label{font-size:12px;color:#788ba2;margin-bottom:7px}
			.card-value{font-size:22px;font-weight:bold;overflow-wrap:anywhere}
			.card-note{font-size:11px;color:#788ba2;margin-top:8px}
			.budget-header{margin-bottom:14px}
			.budget-form{display:flex;gap:8px;flex-wrap:wrap;margin-bottom:12px}
			input{padding:11px;border:1px solid #ccd8e6;border-radius:7px;outline:none}
			input:focus{border-color:#1769db}
			.budget-form input{flex:1;min-width:150px}
			button{padding:11px 16px;border:0;border-radius:7px;background:#1769db;color:white;cursor:pointer}
			.budget-details{background:#f5f8ff;border-radius:8px;padding:13px;margin-top:12px}
			.budget-numbers{display:flex;justify-content:space-between;gap:10px;flex-wrap:wrap;font-size:12px;margin-bottom:12px}
			.progress{height:8px;background:#dfe8f4;border-radius:10px;overflow:hidden}
			.progress-bar{height:100%;background:#1682e8}
			.progress-bar.exceeded{background:#dc3545}
			.budget-status{font-size:12px;font-weight:bold;margin-top:10px}
			.success{color:green}.danger{color:#d93636}
			.warning{margin-top:12px;padding:12px;background:#fff0f0;color:#c52d39;border-radius:8px;font-size:12px;line-height:1.6}
			.table-heading{margin-bottom:14px}
			.search{width:250px;max-width:100%}
			.table-wrapper{overflow-x:auto}
			table{width:100%;min-width:650px;border-collapse:collapse}
			th,td{padding:12px 9px;text-align:left;border-bottom:1px solid #e5ebf2;font-size:12px}
			th{background:#edf4ff;color:#45627f;font-size:10px;text-transform:uppercase}
			.category,.action{display:inline-block;padding:6px 8px;border-radius:5px;text-decoration:none;font-size:11px}
			.category{background:#e8f1ff;color:#1769db}
			.edit{background:#e2f8ec;color:green}.delete{background:#ffe7e7;color:#d93636}
			.empty{text-align:center;padding:22px;color:#788ba2}
			.back{display:inline-block;margin-top:18px;padding:10px 14px;background:#1769db;color:white;text-decoration:none;border-radius:7px;font-size:12px}
			.footer{text-align:center;padding:20px 0 5px;color:#788ba2;font-size:11px}
			@media(max-width:950px){.summary{grid-template-columns:repeat(2,minmax(0,1fr))}}
			@media(max-width:650px){
			.sidebar{width:58px;padding:12px 5px;align-items:center}
			.brand{border:0;padding:5px 0 20px}.brand-icon{padding:9px}
			.brand-text,.nav-title,.link-text{display:none}
			.nav-link{width:44px;height:44px;padding:0;justify-content:center}
			.main{margin-left:58px;width:calc(100% - 58px);padding:12px 9px}
			.topbar h1{font-size:21px}.hero{padding:16px}.hero h2{font-size:18px}
			.summary{grid-template-columns:1fr}.card,.budget-box,.table-card{padding:13px}
			.budget-form{flex-direction:column}.budget-form input,.budget-form button{width:100%}
			.search{width:100%}
			}
			@media(max-width:390px){.date-card,.hero-icon{display:none}}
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
			<a href="dashboard.php" class="nav-link"><span>⌂</span><span class="link-text">Dashboard</span></a>
			<a href="addexpense.html" class="nav-link"><span>＋</span><span class="link-text">Add Expense</span></a>
			<a href="viewexpense.php" class="nav-link active"><span>▤</span><span class="link-text">View Expenses</span></a>
			<a href="profile.php" class="nav-link"><span>♙</span><span class="link-text">My Profile</span></a>

			<div class="sidebar-bottom">
				<a href="dashboard.php" class="nav-link"><span>←</span><span class="link-text">Dashboard</span></a>
				<a href="logout.php" class="nav-link"><span>⇥</span><span class="link-text">Logout</span></a>
			</div>
		</aside>

		<main class="main">
			<header class="topbar">
				<div><h1>My Expenses</h1><p>Track your spending and manage your monthly budget.</p></div>
				<div class="date-card"><span>Current Date & Time</span><strong id="datetime"></strong></div>
			</header>

			<section class="hero">
				<div><h2>Expense Overview 📊</h2><p>Stay organized and keep your budget on track.</p></div>
				<div class="hero-icon">💳</div>
			</section>

			<div class="heading"><h2>Financial Summary</h2><p>Your expense statistics</p></div>

			<section class="summary">
				<div class="card"><div class="card-icon">💳</div><p class="card-label">Total Expenses</p><div class="card-value">₹<?= number_format($total_expense,2) ?></div><p class="card-note">All recorded expenses</p></div>
				<div class="card"><div class="card-icon">📅</div><p class="card-label">This Month</p><div class="card-value">₹<?= number_format($monthly,2) ?></div><p class="card-note">Current month's expenses</p></div>
				<div class="card"><div class="card-icon">📋</div><p class="card-label">Expense Records</p><div class="card-value"><?= $count ?></div><p class="card-note">Number of expense entries</p></div>
			</section>

			<div class="heading"><h2>Monthly Budget</h2><p>Plan your spending</p></div>

			<section class="budget-box">
				<div class="budget-header"><div><h2>Set Your Budget</h2><p>Enter your monthly spending limit.</p></div><div class="card-icon">🎯</div></div>

				<form method="post" class="budget-form">
					<input type="number" name="budget" min="0.01" step="0.01" placeholder="Enter monthly budget" value="<?= $budget>0?e($budget):'' ?>" required>
					<button type="submit" name="set_budget">Save Budget</button>
				</form>

				<?php if($budget>0): ?>
				<div class="budget-details">
					<div class="budget-numbers">
						<span>Budget: <strong>₹<?= number_format($budget,2) ?></strong></span>
						<span>Spent: <strong>₹<?= number_format($monthly,2) ?></strong></span>
						<span><?= $remaining>=0?'Remaining:':'Exceeded: ' ?><strong class="<?= $remaining>=0?'success':'danger' ?>">₹<?= number_format(abs($remaining),2) ?></strong></span>
					</div>
					<div class="progress"><div class="progress-bar <?= $remaining<0?'exceeded':'' ?>" style="width:<?= $percent ?>%"></div></div>
					<p class="budget-status <?= $remaining>=0?'success':'danger' ?>"><?= $remaining>=0?'✓ You are within your monthly budget.':'⚠ Your monthly budget has been exceeded.' ?></p>
				</div>
				<?php endif; ?>

				<?php if($budget>0 && $monthly>$budget): ?>
				<div class="warning">⚠️ <strong>Budget Exceeded!</strong><br>Your monthly expenses are above your planned budget.</div>
				<?php endif; ?>
			</section>

			<div class="heading"><h2>Expense Records</h2><p>View, edit and manage expenses</p></div>

			<section class="table-card">
				<div class="table-heading"><div><h2>All My Expenses</h2><p>Your personal expense history</p></div><input id="search" class="search" placeholder="Search expenses..." onkeyup="searchExpenses()"></div>

				<div class="table-wrapper">
					<table id="expenseTable">
						<thead><tr><th>ID</th><th>Expense Name</th><th>Amount</th><th>Category</th><th>Date</th><th>Edit</th><th>Delete</th></tr></thead>
						<tbody>
							<?php if($count>0): while($row=mysqli_fetch_assoc($result)): ?>
							<tr>
								<td>#<?= (int)$row['id'] ?></td>
								<td><?= e($row['ename']) ?></td>
								<td><strong>₹<?= number_format((float)$row['amount'],2) ?></strong></td>
								<td><span class="category"><?= e($row['category']) ?></span></td>
								<td><?= e($row['edate']) ?></td>
								<td><a class="action edit" href="editexpense.php?id=<?= (int)$row['id'] ?>">Edit</a></td>
								<td><a class="action delete" href="deleteexpense.php?id=<?= (int)$row['id'] ?>" onclick="return confirm('Are you sure you want to delete this expense?')">Delete</a></td>
							</tr>
							<?php endwhile; else: ?>
							<tr><td colspan="7" class="empty">No expenses found. Add your first expense.</td></tr>
							<?php endif; ?>
						</tbody>
					</table>
				</div>
			</section>
			<a href="dashboard.php" class="back">← Back to Dashboard</a>
			<footer class="footer">Expense Management System · Personal Finance Dashboard</footer>
		</main>
		</div>
		<script>
		function updateDateTime(){
			const now=new Date();
			document.getElementById("datetime").textContent=now.toLocaleDateString("en-GB")+" · "+now.toLocaleTimeString("en-IN");
		}
		updateDateTime();
		setInterval(updateDateTime,1000);
		function searchExpenses(){
			const q=document.getElementById("search").value.toLowerCase();
			document.querySelectorAll("#expenseTable tbody tr").forEach(row=>{
				row.style.display=row.textContent.toLowerCase().includes(q)?"":"none";
			});
		}
		</script>
	</body>
</html>
