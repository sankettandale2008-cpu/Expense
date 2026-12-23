```php
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "expense_db");
if (!$conn) die("Database connection failed.");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: addexpense.html");
    exit();
}

$user_id = (int)$_SESSION['user_id'];
$ename = trim($_POST['ename'] ?? '');
$amount = $_POST['amount'] ?? '';
$category = trim($_POST['category'] ?? '');
$edate = $_POST['edate'] ?? '';

$error = "";
$success = false;
$expense_id = 0;

$date = DateTime::createFromFormat('!Y-m-d', $edate);

if ($ename === '' || $category === '' || $edate === '') {
    $error = "Please fill in all expense details.";
} elseif (!is_numeric($amount) || (float)$amount <= 0) {
    $error = "Enter an amount greater than zero.";
} elseif (!$date || $date->format('Y-m-d') !== $edate) {
    $error = "Please select a valid expense date.";
}

if ($error === "") {
    $amount = (float)$amount;

    $stmt = mysqli_prepare($conn,
        "INSERT INTO expense (user_id, ename, amount, category, edate)
         VALUES (?, ?, ?, ?, ?)");

    if ($stmt) {
        mysqli_stmt_bind_param($stmt, "isdss",
            $user_id, $ename, $amount, $category, $edate);

        if (mysqli_stmt_execute($stmt)) {
            $success = true;
            $expense_id = mysqli_insert_id($conn);
        } else {
            $error = "Expense could not be saved. Please try again.";
        }
        mysqli_stmt_close($stmt);
    } else {
        $error = "Unable to process your request.";
    }
}

mysqli_close($conn);

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $success ? 'Expense Saved' : 'Expense Error' ?> | Expense Manager</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
*{margin:0;padding:0;box-sizing:border-box}
body{min-height:100vh;font-family:Inter,Arial,sans-serif;color:#182238;
background:linear-gradient(135deg,#edf3ff,#f5f0ff);display:flex;flex-direction:column}
header{height:65px;padding:0 7%;display:flex;align-items:center;
justify-content:space-between;background:#fff;border-bottom:1px solid #e8edf5}
.brand{display:flex;align-items:center;gap:10px;font-weight:800;font-size:17px}
.logo{background:linear-gradient(135deg,#246bfe,#6147ed);color:#fff;
padding:10px 13px;border-radius:11px}
.badge{font-size:11px;font-weight:700;padding:8px 11px;border-radius:20px;
background:<?= $success ? '#e8f9f0' : '#fff0f0' ?>;
color:<?= $success ? '#15945b' : '#c43232' ?>}
main{flex:1;display:grid;place-items:center;padding:25px 15px}
.card{width:100%;max-width:420px;background:#fff;padding:26px;
border:1px solid #e8edf5;border-radius:20px;text-align:center;
box-shadow:0 20px 55px #23365f18;animation:show .4s ease}
@keyframes show{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:translateY(0)}}
.icon{width:60px;height:60px;margin:0 auto 15px;border-radius:19px;
display:grid;place-items:center;font-size:30px;font-weight:700}
.ok{background:#e8f9f0;color:#15945b}
.fail{background:#fff0f0;color:#c43232}
.tag{font-size:10px;letter-spacing:2px;color:#2563eb;font-weight:800;margin-bottom:9px}
h1{font-size:23px;margin-bottom:10px}
p{font-size:12px;color:#718096;line-height:1.7;margin-bottom:18px}
.details{padding:12px 14px;background:#f8faff;border:1px solid #e8edf5;
border-radius:12px;margin-bottom:18px;text-align:left}
.item{display:flex;justify-content:space-between;gap:12px;padding:8px 0;
font-size:12px;border-bottom:1px solid #e8edf5}
.item:last-child{border:0}
.label{color:#778399}
.value{font-weight:700;text-align:right;overflow-wrap:anywhere}
.amount{color:#176bdb;font-size:15px}
.actions{display:grid;grid-template-columns:1fr 1fr;gap:10px}
.btn{padding:11px 8px;border-radius:10px;text-decoration:none;font-size:11px;
font-weight:700;display:flex;align-items:center;justify-content:center;transition:.2s}
.btn:hover{transform:translateY(-2px)}
.primary{background:linear-gradient(135deg,#246bfe,#5145e5);color:white}
.secondary{background:white;border:1px solid #dce3ef;color:#344054}
.full{grid-column:1/-1}
footer{text-align:center;padding:15px;background:white;border-top:1px solid #e8edf5;
font-size:11px;color:#8994a7}
@media(max-width:440px){header{padding:0 14px}.brand{font-size:14px}
.card{padding:22px 17px}.actions{grid-template-columns:1fr}.full{grid-column:auto}}
</style>
</head>
<body>
<header>
    <div class="brand"><div class="logo">₹</div>Expense Manager</div>
    <div class="badge"><?= $success ? '✓ Expense Saved' : '⚠ Action Required' ?></div>
</header>
<main>
<section class="card">
<?php if ($success): ?>
    <div class="icon ok">✓</div>
    <div class="tag">EXPENSE MANAGEMENT</div>
    <h1>Expense Added Successfully!</h1>
    <p>Your expense has been recorded successfully.</p>
    <div class="details">
        <div class="item"><span class="label">Expense Name</span><span class="value"><?= e($ename) ?></span></div>
        <div class="item"><span class="label">Amount</span><span class="value amount">₹<?= number_format($amount,2) ?></span></div>
        <div class="item"><span class="label">Category</span><span class="value"><?= e($category) ?></span></div>
        <div class="item"><span class="label">Expense Date</span><span class="value"><?= e($edate) ?></span></div>
        <div class="item"><span class="label">Transaction ID</span><span class="value">#<?= (int)$expense_id ?></span></div>
    </div>
    <div class="actions">
        <a href="viewexpense.php" class="btn primary">View Expenses →</a>
        <a href="addexpense.html" class="btn secondary">+ Add Another</a>
        <a href="dashboard.php" class="btn secondary full">← Back to Dashboard</a>
    </div>
<?php else: ?>
    <div class="icon fail">!</div>
    <div class="tag">UNABLE TO SAVE</div>
    <h1>Something Went Wrong</h1>
    <p><?= e($error) ?></p>
    <div class="actions">
        <a href="addexpense.html" class="btn primary full">Try Again</a>
        <a href="dashboard.php" class="btn secondary full">Back to Dashboard</a>
    </div>
<?php endif; ?>
</section>
</main>
<footer>© <?= date('Y') ?> Expense Manager · Manage your money smarter.</footer>
</body>
</html>
```