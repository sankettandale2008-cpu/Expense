
<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

$conn = mysqli_connect("localhost", "root", "", "expense_db");
if (!$conn) {
    die("Database connection failed.");
}

$user_id = (int)$_SESSION['user_id'];
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$id || $id < 1) {
    header("Location: viewexpense.php");
    exit();
}

$stmt = mysqli_prepare($conn, "SELECT id, ename, amount, category, edate FROM expense WHERE id = ? AND user_id = ?");
mysqli_stmt_bind_param($stmt, "ii", $id, $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$row) {
    mysqli_close($conn);
    echo "<script>alert('You cannot edit this expense.');window.location.href='viewexpense.php';</script>";
    exit();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

$categories = [
    "Food", "Travel", "Shopping", "Bills", "Education",
    "Health", "Entertainment", "Rent", "Other"
];

mysqli_close($conn);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Expense | Expense Manager</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
/* 1. Global Styles */
*{margin:0;padding:0;box-sizing:border-box}
:root{--blue:#4f46e5;--purple:#7c3aed;--dark:#1e293b;--muted:#8490a5;--border:#e1e6f0;--bg:#f3f5fc}
body{min-height:100vh;padding:35px 18px;font-family:'Inter',Arial,sans-serif;background:#f3f5fc;color:var(--dark);display:flex;justify-content:center;align-items:center;overflow-x:hidden}
body:before,body:after{content:"";position:fixed;width:280px;height:280px;border-radius:50%;filter:blur(2px);z-index:-1;opacity:.65;pointer-events:none}
body:before{top:-90px;left:-70px;background:linear-gradient(135deg,#8b5cf6,#60a5fa)}
body:after{bottom:-100px;right:-60px;background:linear-gradient(135deg,#38bdf8,#818cf8)}

/* 2. Main Container */
.container{width:100%;max-width:520px;background:#fff;border:1px solid rgba(255,255,255,.8);border-radius:24px;overflow:hidden;box-shadow:0 24px 65px rgba(38,54,105,.16);animation:slideUp .5s ease-out}
@keyframes slideUp{from{opacity:0;transform:translateY(25px)}to{opacity:1;transform:translateY(0)}}

/* 3. Gradient Header */
.header{position:relative;overflow:hidden;padding:30px;color:#fff;background:linear-gradient(120deg,#4338ca,#6366f1,#8b5cf6)}
.header:after{content:"";position:absolute;width:150px;height:150px;border:25px solid rgba(255,255,255,.09);border-radius:50%;right:-30px;top:-55px;pointer-events:none}
.brand{display:flex;align-items:center;gap:10px;margin-bottom:25px;font-size:13px;font-weight:700;letter-spacing:1.2px;text-transform:uppercase}
.brand-icon{width:38px;height:38px;display:grid;place-items:center;border-radius:12px;background:rgba(255,255,255,.17);font-size:20px}
.header h1{font-size:27px;margin-bottom:9px;letter-spacing:-.7px}
.header p{color:#e0e7ff;font-size:13px;line-height:1.7}

/* 4. Form Layout */
.form-body{padding:30px}
.form-heading{margin-bottom:24px}
.form-heading h2{font-size:18px;margin-bottom:7px}
.form-heading p{color:var(--muted);font-size:12px}
.field{margin-bottom:20px}
label{display:block;margin-bottom:9px;font-size:13px;font-weight:700;color:#344054}
.input-wrap{position:relative}
.field-icon{position:absolute;left:15px;top:50%;transform:translateY(-50%);font-size:17px;pointer-events:none}

/* 5. Inputs and Dropdowns */
input,select{width:100%;height:49px;padding:0 14px 0 44px;border:1px solid var(--border);border-radius:12px;background:#fafbff;color:#26324b;font-family:inherit;font-size:13px;outline:none;transition:border-color .25s,box-shadow .25s,background .25s}
input:focus,select:focus{border-color:#6366f1;background:#fff;box-shadow:0 0 0 4px rgba(99,102,241,.11)}
input:hover,select:hover{border-color:#b7bdf8}
.amount-box{position:relative}
.currency{position:absolute;left:15px;top:50%;transform:translateY(-50%);font-weight:800;color:#6366f1;pointer-events:none}
.amount-box input{padding-left:35px;font-weight:700}
.amount-note{display:block;margin-top:7px;color:#98a2b3;font-size:11px}

/* 6. Form Buttons */
.buttons{display:flex;gap:12px;margin-top:28px}
.btn{flex:1;min-height:49px;display:flex;align-items:center;justify-content:center;gap:8px;padding:12px;border-radius:12px;font-family:inherit;font-size:13px;font-weight:700;text-decoration:none;cursor:pointer;transition:transform .2s,box-shadow .2s,background .2s}
.btn:hover{transform:translateY(-2px)}
.btn-primary{border:none;color:#fff;background:linear-gradient(110deg,var(--blue),var(--purple));box-shadow:0 8px 18px rgba(99,102,241,.22)}
.btn-primary:hover{box-shadow:0 12px 23px rgba(99,102,241,.3)}
.btn-secondary{border:1px solid var(--border);background:#fff;color:#475467}
.btn-secondary:hover{background:#f7f8fc}

/* 7. Footer */
.footer{padding:17px 25px;text-align:center;color:#98a2b3;background:#fafbff;border-top:1px solid #edf0f7;font-size:11px}

/* 8. Responsive Design */
@media(max-width:480px){
 body{padding:18px 12px}
 .header,.form-body{padding:23px 20px}
 .header h1{font-size:23px}
 .buttons{flex-direction:column}
 .container{border-radius:20px}
}
@media(prefers-reduced-motion:reduce){
 *,*:before,*:after{animation:none!important;transition:none!important}
}
</style>
</head>

<body>
<div class="container">

    <div class="header">
        <div class="brand">
            <div class="brand-icon">₹</div>
            Expense Manager
        </div>
        <h1>Edit Your Expense</h1>
        <p>Update your expense details and keep your records accurate.</p>
    </div>

    <div class="form-body">
        <div class="form-heading">
            <h2>Expense Details</h2>
            <p>Make your changes below and save them.</p>
        </div>

        <form action="updateexpense.php" method="post" id="expenseForm">
            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">

            <div class="field">
                <label for="ename">Expense Name</label>
                <div class="input-wrap">
                    <span class="field-icon">🧾</span>
                    <input type="text" id="ename" name="ename" maxlength="100"
                           required placeholder="e.g. Grocery shopping"
                           value="<?= e($row['ename']) ?>">
                </div>
            </div>

            <div class="field">
                <label for="amount">Amount (₹)</label>
                <div class="amount-box">
                    <span class="currency">₹</span>
                    <input type="number" id="amount" name="amount"
                           min="0.01" max="99999999.99" step="0.01"
                           required placeholder="Enter amount"
                           value="<?= e($row['amount']) ?>">
                </div>
                <span class="amount-note">Enter the amount you spent.</span>
            </div>

            <div class="field">
                <label for="category">Expense Category</label>
                <div class="input-wrap">
                    <span class="field-icon">📂</span>
                    <select id="category" name="category" required>
                        <option value="">Select a category</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= e($category) ?>"
                                <?= $row['category'] === $category ? 'selected' : '' ?>>
                                <?= e($category) ?>
                            </option>
                        <?php endforeach; ?>

                        <?php if (
                            $row['category'] !== '' &&
                            !in_array($row['category'], $categories, true)
                        ): ?>
                            <option value="<?= e($row['category']) ?>" selected>
                                <?= e($row['category']) ?>
                            </option>
                        <?php endif; ?>
                    </select>
                </div>
            </div>

            <div class="field">
                <label for="edate">Expense Date</label>
                <div class="input-wrap">
                    <span class="field-icon">📅</span>
                    <input type="date" id="edate" name="edate"
                           required value="<?= e($row['edate']) ?>">
                </div>
            </div>

            <div class="buttons">
                <a href="viewexpense.php" class="btn btn-secondary">← Cancel</a>
                <button type="submit" class="btn btn-primary">✓ Save Changes</button>
            </div>
        </form>
    </div>

    <div class="footer">
        🔒 Your expense records are linked to your account.
    </div>
</div>

<script>
document.getElementById("expenseForm").addEventListener("submit", function(event) {
    const amount = parseFloat(document.getElementById("amount").value);

    if (!Number.isFinite(amount) || amount <= 0) {
        event.preventDefault();
        alert("Please enter an amount greater than zero.");
    }
});
</script>
</body>
</html>
