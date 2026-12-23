```php
<?php
session_start();

if (!isset($_SESSION['username']) || !isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "expense_db");
if (!$conn) die("Database connection failed!");

$user_id = (int)$_SESSION['user_id'];

$stmt = mysqli_prepare($conn,
    "SELECT fullname, email, mobile, username FROM user WHERE id = ?");

if (!$stmt) die("Database query failed.");

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);

if (!$row) die("Profile information not found.");

$username = htmlspecialchars($row['username'] ?? '');
$initial = strtoupper(substr($row['username'] ?? 'U', 0, 1));
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile | Expense Manager</title>

<style>
*{margin:0;padding:0;box-sizing:border-box;font-family:'Segoe UI',Arial,sans-serif}
body{min-height:100vh;background:#f2f5ff;color:#243047}
.layout{display:flex;min-height:100vh}
.sidebar{width:245px;padding:25px 17px;background:linear-gradient(180deg,#103f70,#075a99,#064577);color:white;position:fixed;top:0;bottom:0;display:flex;flex-direction:column;z-index:5}
.brand{display:flex;align-items:center;gap:12px;padding:5px 7px 25px;border-bottom:1px solid #ffffff25}
.brand-icon{width:43px;height:43px;display:grid;place-items:center;border-radius:13px;background:linear-gradient(135deg,#36b7ff,#1269f5);font-size:23px}
.brand h2{font-size:16px}.brand p{font-size:10px;color:#c6e6ff;margin-top:5px}
.nav-title{font-size:10px;letter-spacing:1.5px;color:#a7c9e9;margin:28px 10px 13px}
.nav-link{display:flex;align-items:center;gap:12px;padding:13px;margin-bottom:8px;color:#dceeff;text-decoration:none;border-radius:10px;font-size:13px;transition:.25s}
.nav-link span{font-size:19px}
.nav-link:hover,.nav-link.active{background:linear-gradient(100deg,#1678ed,#248ff0);color:white}
.sidebar-bottom{margin-top:auto;border-top:1px solid #ffffff25;padding-top:17px}
.user-mini{display:flex;align-items:center;gap:10px;margin-bottom:15px}
.avatar{width:40px;height:40px;display:grid;place-items:center;border-radius:50%;background:#d7edff;color:#075a99;font-weight:bold;flex-shrink:0}
.user-mini h4{font-size:12px}.user-mini p{font-size:10px;color:#b9dcf8;margin-top:4px}
.logout{background:#ffffff15}
.main{flex:1;min-width:0;margin-left:245px;padding:30px}
.topbar{margin-bottom:27px}
.topbar h1{font-size:27px;color:#153b65}
.topbar p{font-size:12px;color:#8190a5;margin-top:7px}
.profile-wrap{max-width:1000px;margin:0 auto}
.profile-card{background:#fff;border-radius:20px;overflow:hidden;box-shadow:0 18px 45px rgba(30,60,120,.13)}
.card-head{padding:25px 36px;background:linear-gradient(110deg,#4f46e5,#8b5cf6);color:#fff}
.card-head h2{font-size:27px;margin-bottom:8px}
.card-head p{font-size:14px;line-height:1.6;color:#eeedff}
.card-body{padding:30px 36px 36px}
.profile-top{display:flex;justify-content:space-between;align-items:center;gap:15px;flex-wrap:wrap;margin-bottom:30px}
.profile-top h2{font-size:26px;color:#153b65;margin-bottom:8px}
.profile-top p{font-size:13px;color:#8190a5}
.section-title{font-size:21px;color:#202b40;margin-bottom:8px}
.section-subtitle{font-size:14px;color:#8795ad;margin-bottom:27px}
table{width:100%;border-collapse:collapse}
td{padding:18px 16px;border:1px solid #e0e7f5;font-size:15px;overflow-wrap:anywhere}
td:first-child{width:30%;font-weight:600;color:#4c5b75;background:#f8faff}
tr:hover td{background:#f7f9ff}
.actions{display:flex;gap:14px;margin-top:28px;flex-wrap:wrap}
.btn{display:flex;align-items:center;justify-content:center;gap:8px;min-height:52px;padding:13px 18px;border:1px solid #dfe6f4;border-radius:13px;text-decoration:none;font-size:14px;font-weight:700;transition:.25s}
.btn:hover{transform:translateY(-2px);box-shadow:0 9px 20px rgba(35,54,100,.12)}
.profile-top .btn{min-width:150px}
.edit{background:linear-gradient(110deg,#4f46e5,#7c3aed);color:#fff;border-color:transparent}
.password{background:#fff;color:#4f46e5;flex:1}
.back{background:#fff;color:#475569;flex:1}
.footer{text-align:center;padding:28px 0 5px;color:#8795ad;font-size:11px}

@media(max-width:850px){
.main{padding:25px 20px}
.card-head{padding:23px 28px}
.card-body{padding:25px 28px}
}
@media(max-width:700px){
.sidebar{width:70px;padding:20px 9px;align-items:center}
.brand{padding:0 0 22px;border:0}
.brand-text,.nav-title,.link-text,.user-info{display:none}
.nav-link{width:48px;height:48px;justify-content:center;padding:0}
.sidebar-bottom{width:100%}
.user-mini{justify-content:center}
.main{margin-left:70px;padding:20px 13px}
.topbar h1{font-size:22px}
.card-head{padding:22px}
.card-head h2{font-size:24px}
.card-body{padding:22px}
.profile-top h2{font-size:23px}
}
@media(max-width:480px){
.main{padding:15px 10px}
.profile-top{align-items:flex-start}
.profile-top .btn{width:100%}
.actions{flex-direction:column}
.btn{width:100%}
td{padding:13px 10px;font-size:13px}
td:first-child{width:38%}
}
@media(prefers-reduced-motion:reduce){
*,*:before,*:after{animation:none!important;transition:none!important}
}
</style>
</head>

<body>
<div class="layout">

<aside class="sidebar">
    <div class="brand">
        <div class="brand-icon">💰</div>
        <div class="brand-text">
            <h2>Expense Manager</h2>
            <p>PERSONAL FINANCE</p>
        </div>
    </div>

    <div class="nav-title">MAIN MENU</div>

    <a href="dashboard.php" class="nav-link">
        <span>⌂</span><span class="link-text">Dashboard</span>
    </a>

    <a href="addexpense.html" class="nav-link">
        <span>＋</span><span class="link-text">Add Expense</span>
    </a>

    <a href="viewexpense.php" class="nav-link">
        <span>▤</span><span class="link-text">View Expenses</span>
    </a>

    <a href="profile.php" class="nav-link active">
        <span>♙</span><span class="link-text">My Profile</span>
    </a>

    <div class="sidebar-bottom">
        <div class="user-mini">
            <div class="avatar"><?= htmlspecialchars($initial) ?></div>
            <div class="user-info">
                <h4><?= $username ?></h4>
                <p>Personal Account</p>
            </div>
        </div>

        <a href="logout.php" class="nav-link logout">
            <span>⇥</span><span class="link-text">Logout</span>
        </a>
    </div>
</aside>

<main class="main">
    <header class="topbar">
        <h1>My Profile</h1>
        <p>Manage your account information and security.</p>
    </header>

    <div class="profile-wrap">
        <section class="profile-card">

            <div class="card-head">
                <h2>User Profile</h2>
                <p>View your account details and manage your personal information.</p>
            </div>

            <div class="card-body">
                <div class="profile-top">
                    <div>
                        <h2>Profile Information</h2>
                        <p>Manage your registered account details.</p>
                    </div>

                    <a href="editprofile.php" class="btn edit">
                        ✎ Edit Profile
                    </a>
                </div>

                <h3 class="section-title">Profile Details</h3>
                <p class="section-subtitle">Your registered account details.</p>

                <table>
                    <tr>
                        <td>Full Name</td>
                        <td><?= htmlspecialchars($row['fullname'] ?? '') ?></td>
                    </tr>
                    <tr>
                        <td>Email</td>
                        <td><?= htmlspecialchars($row['email'] ?? '') ?></td>
                    </tr>
                    <tr>
                        <td>Mobile</td>
                        <td><?= htmlspecialchars($row['mobile'] ?? '') ?></td>
                    </tr>
                    <tr>
                        <td>Username</td>
                        <td><?= htmlspecialchars($row['username'] ?? '') ?></td>
                    </tr>
                </table>

                <div class="actions">
                    <a href="changepassword.php" class="btn password">
                        🔒 Change Password
                    </a>
                    <a href="dashboard.php" class="btn back">
                        ← Back to Dashboard
                    </a>
                </div>
            </div>
        </section>
    </div>

    <footer class="footer">
        Expense Management System · Personal Finance
    </footer>
</main>

</div>
</body>
</html>
```