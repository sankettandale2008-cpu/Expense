
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "expense_db");

if (!$conn) {
    die("Database connection failed. Please check XAMPP MySQL.");
}

$user_id = (int)$_SESSION['user_id'];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$status = "error";
$message = "Invalid expense ID.";
$expense = null;

if ($id && $id > 0) {
    $check = mysqli_prepare(
        $conn,
        "SELECT id, ename, amount FROM expense WHERE id = ? AND user_id = ?"
    );

    mysqli_stmt_bind_param($check, "ii", $id, $user_id);
    mysqli_stmt_execute($check);
    $result = mysqli_stmt_get_result($check);
    $expense = mysqli_fetch_assoc($result);
    mysqli_stmt_close($check);

    if (!$expense) {
        $message = "Expense not found, or you do not have permission to delete it.";
    } elseif ($_SERVER['REQUEST_METHOD'] === 'POST' &&
              isset($_POST['confirm_delete'])) {

        $delete = mysqli_prepare(
            $conn,
            "DELETE FROM expense WHERE id = ? AND user_id = ?"
        );

        mysqli_stmt_bind_param($delete, "ii", $id, $user_id);

        if (mysqli_stmt_execute($delete) &&
            mysqli_stmt_affected_rows($delete) === 1) {
            $status = "success";
            $message = "Your expense has been deleted successfully.";
        } else {
            $message = "Unable to delete this expense. Please try again.";
        }

        mysqli_stmt_close($delete);
    } else {
        $status = "confirm";
        $message = "Please confirm that you want to delete this expense.";
    }
}

mysqli_close($conn);

function escape($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Delete Expense | Expense Manager</title>
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

	<style>
	/* 1. Global Styles */
	*{margin:0;padding:0;box-sizing:border-box}
	:root{--blue:#3563f7;--purple:#654ce7;--dark:#17233b;--muted:#77839a;--border:#e8edf5;--bg:#f5f7fc;--white:#fff}
	body{min-height:100vh;display:flex;flex-direction:column;font-family:'Inter',Arial,sans-serif;color:var(--dark);background:radial-gradient(circle at 10% 10%,#dce7ff,transparent 35%),radial-gradient(circle at 90% 90%,#e6e0ff,transparent 35%),var(--bg)}
	a{color:inherit;text-decoration:none}
	button{font-family:inherit}

	/* 2. Header and Branding */
	header{height:76px;padding:0 7%;display:flex;align-items:center;background:#fff;border-bottom:1px solid var(--border)}
	.brand{display:flex;align-items:center;gap:12px;font-size:19px;font-weight:800}
	.brand-icon{width:43px;height:43px;display:grid;place-items:center;border-radius:13px;color:#fff;font-size:23px;background:linear-gradient(135deg,var(--blue),var(--purple));box-shadow:0 6px 15px #3563f72b}

	/* 3. Main Layout */
	main{flex:1;display:grid;place-items:center;padding:35px 18px}
	.card{width:100%;max-width:480px;padding:38px;background:#fff;border:1px solid #e7ecf4;border-radius:25px;box-shadow:0 25px 75px #20365c15;text-align:center;animation:appear .5s ease both}
	@keyframes appear{from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:translateY(0)}}

	/* 4. Status Icons */
	.icon{width:78px;height:78px;display:grid;place-items:center;margin:0 auto 23px;border-radius:25px;font-size:35px}
	.icon.confirm{background:#fff3e5;color:#d97706}
	.icon.success{background:#e8f9f0;color:#15945b}
	.icon.error{background:#fff0f0;color:#c43232}

	/* 5. Headings and Description */
	.eyebrow{color:var(--blue);font-size:10px;font-weight:800;letter-spacing:2px;margin-bottom:12px}
	h1{font-size:27px;letter-spacing:-.8px;margin-bottom:12px}
	.description{color:var(--muted);font-size:12px;line-height:1.8;margin-bottom:24px}

	/* 6. Expense Details */
	.expense-detail{display:flex;justify-content:space-between;align-items:flex-start;gap:15px;text-align:left;padding:17px;margin-bottom:23px;border:1px solid var(--border);border-radius:14px;background:#f8faff}
	.detail-label{color:var(--muted);font-size:11px;margin-bottom:7px}
	.detail-name{font-size:14px;font-weight:800;overflow-wrap:anywhere}
	.detail-amount{color:var(--blue);font-size:16px;font-weight:800;white-space:nowrap}

	/* 7. Buttons and Actions */
	.actions{display:grid;grid-template-columns:1fr 1fr;gap:12px}
	.btn{min-height:47px;display:flex;justify-content:center;align-items:center;padding:12px;border:1px solid transparent;border-radius:11px;font-size:12px;font-weight:800;cursor:pointer;transition:all .25s ease}
	.btn:hover{transform:translateY(-2px)}
	.danger{color:#fff;background:linear-gradient(110deg,#e5484d,#c92b35);box-shadow:0 8px 18px #e5484d25}
	.danger:hover{box-shadow:0 10px 22px #e5484d45}
	.primary{color:#fff;background:linear-gradient(110deg,var(--blue),var(--purple));box-shadow:0 6px 15px #3563f725}
	.primary:hover{box-shadow:0 9px 20px #3563f740}
	.secondary{color:#526078;background:#fff;border-color:#dce3ef}
	.secondary:hover{background:#f4f7ff;border-color:#b9c8e5}
	.full{grid-column:1/-1}

	/* 8. Footer */
	footer{padding:20px;text-align:center;color:#8994a7;background:#fff;border-top:1px solid var(--border);font-size:11px}

	/* 9. Responsive Design */
	@media(max-width:480px){
	header{height:68px;padding:0 20px}
	.brand{font-size:17px}
	.brand-icon{width:39px;height:39px}
	main{padding:25px 14px}
	.card{padding:28px 20px;border-radius:20px}
	h1{font-size:24px}
	.expense-detail{padding:14px;gap:10px}
	.detail-name{font-size:12px}
	.detail-amount{font-size:14px}
	.actions{grid-template-columns:1fr}
	.full{grid-column:auto}
	}
	@media(prefers-reduced-motion:reduce){
	*,*::before,*::after{animation:none!important;transition:none!important}
	}
	</style>
</head>

<body>
<header>
    <div class="brand">
        <div class="brand-icon">₹</div>
        <span>Expense Manager</span>
    </div>
</header>

<main>
    <section class="card">
        <?php if ($status === "confirm"): ?>

            <div class="icon confirm">!</div>
            <div class="eyebrow">CONFIRM ACTION</div>
            <h1>Delete This Expense?</h1>
            <p class="description">
                Are you sure you want to delete this record?
                This action cannot be undone.
            </p>

            <div class="expense-detail">
                <div>
                    <div class="detail-label">Expense Name</div>
                    <div class="detail-name"><?= escape($expense['ename']) ?></div>
                </div>
                <div>
                    <div class="detail-label">Amount</div>
                    <div class="detail-amount">
                        ₹<?= number_format((float)$expense['amount'], 2) ?>
                    </div>
                </div>
            </div>

            <form method="POST" action="deleteexpense.php?id=<?= (int)$id ?>">
                <div class="actions">
                    <button type="submit" name="confirm_delete" value="1"
                            class="btn danger">Yes, Delete</button>
                    <a href="viewexpense.php" class="btn secondary">Cancel</a>
                </div>
            </form>

        <?php elseif ($status === "success"): ?>

            <div class="icon success">✓</div>
            <div class="eyebrow">ACTION COMPLETED</div>
            <h1>Expense Deleted</h1>
            <p class="description"><?= escape($message) ?></p>

            <div class="actions">
                <a href="viewexpense.php" class="btn primary full">View Expenses →</a>
                <a href="dashboard.php" class="btn secondary full">Back to Dashboard</a>
            </div>

        <?php else: ?>

            <div class="icon error">!</div>
            <div class="eyebrow">ACTION NOT COMPLETED</div>
            <h1>Unable to Delete</h1>
            <p class="description"><?= escape($message) ?></p>

            <div class="actions">
                <a href="viewexpense.php" class="btn primary full">Return to Expenses</a>
                <a href="dashboard.php" class="btn secondary full">Back to Dashboard</a>
            </div>

        <?php endif; ?>
    </section>
</main>

<footer>
    © <?= date('Y') ?> Expense Manager · Manage your money smarter.
</footer>
</body>
</html>
