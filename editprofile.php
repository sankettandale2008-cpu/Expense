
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

$stmt = mysqli_prepare(
    $conn,
    "SELECT id, fullname, email, mobile, username FROM user WHERE id = ? LIMIT 1"
);
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$row) {
    mysqli_close($conn);
    session_destroy();
    header("Location: login.html");
    exit();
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
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Profile | Expense Manager</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
/* 1. Global Styles */
*{margin:0;padding:0;box-sizing:border-box}
:root{--blue:#4f46e5;--purple:#7c3aed;--dark:#1e293b;--muted:#8490a5;--border:#e1e6f0}
body{min-height:100vh;padding:30px 16px;display:flex;justify-content:center;align-items:center;font-family:'Inter',Arial,sans-serif;background:#f3f5fc;color:var(--dark);overflow-x:hidden}
body:before,body:after{content:"";position:fixed;width:280px;height:280px;border-radius:50%;z-index:-1;opacity:.7;pointer-events:none}
body:before{top:-100px;left:-80px;background:linear-gradient(135deg,#818cf8,#38bdf8)}
body:after{right:-90px;bottom:-100px;background:linear-gradient(135deg,#a78bfa,#60a5fa)}

/* 2. Main Container */
.container{width:100%;max-width:540px;background:#fff;border:1px solid rgba(255,255,255,.8);border-radius:24px;overflow:hidden;box-shadow:0 24px 65px rgba(38,54,105,.16);animation:slideUp .55s ease-out}
@keyframes slideUp{from{opacity:0;transform:translateY(25px)}to{opacity:1;transform:translateY(0)}}

/* 3. Gradient Header */
.header{position:relative;padding:30px;color:#fff;background:linear-gradient(120deg,#4338ca,#6366f1,#8b5cf6);overflow:hidden}
.header:after{content:"";position:absolute;width:150px;height:150px;right:-35px;top:-60px;border:25px solid rgba(255,255,255,.1);border-radius:50%;pointer-events:none}
.brand{display:flex;align-items:center;gap:10px;margin-bottom:25px;font-size:12px;font-weight:800;letter-spacing:1.2px;text-transform:uppercase}
.brand-icon{width:38px;height:38px;display:grid;place-items:center;border-radius:12px;background:rgba(255,255,255,.18);font-size:21px}
.header h1{font-size:27px;letter-spacing:-.7px;margin-bottom:9px}
.header p{max-width:350px;color:#e0e7ff;font-size:13px;line-height:1.7}

/* 4. Form Layout */
.form-body{padding:30px}
.section-heading{margin-bottom:25px}
.section-heading h2{font-size:18px;margin-bottom:7px}
.section-heading p{font-size:12px;color:var(--muted)}
.field{margin-bottom:19px}
label{display:block;margin-bottom:9px;color:#344054;font-size:13px;font-weight:700}
.input-wrap{position:relative}
.field-icon{position:absolute;left:15px;top:50%;transform:translateY(-50%);font-size:16px;pointer-events:none}

/* 5. Input Fields */
input{width:100%;height:49px;padding:0 14px 0 44px;border:1px solid var(--border);border-radius:12px;outline:none;background:#fafbff;color:#26324b;font-family:inherit;font-size:13px;transition:border-color .25s,box-shadow .25s,background .25s}
input:focus{border-color:#6366f1;background:#fff;box-shadow:0 0 0 4px rgba(99,102,241,.11)}
input:hover{border-color:#b7bdf8}
.username-note{margin-top:7px;color:#98a2b3;font-size:11px}

/* 6. Form Buttons */
.buttons{display:flex;gap:12px;margin-top:28px}
.btn{min-height:49px;flex:1;display:flex;align-items:center;justify-content:center;gap:8px;border:1px solid transparent;border-radius:12px;padding:12px;font-family:inherit;font-size:13px;font-weight:700;text-decoration:none;cursor:pointer;transition:transform .2s,box-shadow .2s,background .2s}
.btn:hover{transform:translateY(-2px)}
.btn-primary{color:#fff;background:linear-gradient(110deg,var(--blue),var(--purple));box-shadow:0 8px 18px rgba(99,102,241,.22)}
.btn-primary:hover{box-shadow:0 12px 23px rgba(99,102,241,.3)}
.btn-secondary{border-color:var(--border);color:#475467;background:#fff}
.btn-secondary:hover{background:#f7f8fc}

/* 7. Change Password Link */
.password-link{width:100%;margin-top:13px;padding:14px;display:flex;align-items:center;justify-content:center;gap:8px;border:1px solid #e0e7ff;border-radius:12px;background:#f5f6ff;color:#5145cd;text-decoration:none;font-size:13px;font-weight:700;transition:background .2s,transform .2s}
.password-link:hover{background:#eceeff;transform:translateY(-1px)}

/* 8. Footer */
.footer{padding:17px 20px;text-align:center;color:#98a2b3;background:#fafbff;border-top:1px solid #edf0f7;font-size:11px}

/* 9. Responsive Design */
@media(max-width:480px){
 body{padding:16px 10px}
 .header,.form-body{padding:23px 19px}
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

    <!-- Header -->
    <div class="header">
        <div class="brand">
            <div class="brand-icon">₹</div>
            Expense Manager
        </div>
        <h1>Edit Your Profile</h1>
        <p>Keep your personal information up to date and manage your account easily.</p>
    </div>

    <!-- Profile Form -->
    <div class="form-body">
        <div class="section-heading">
            <h2>Personal Information</h2>
            <p>Update the details associated with your account.</p>
        </div>

        <form action="updateprofile.php" method="post" id="profileForm">
            <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">

            <div class="field">
                <label for="fullname">Full Name</label>
                <div class="input-wrap">
                    <span class="field-icon">👤</span>
                    <input type="text" id="fullname" name="fullname"
                           maxlength="100" required
                           placeholder="Enter your full name"
                           value="<?= e($row['fullname']) ?>">
                </div>
            </div>

            <div class="field">
                <label for="email">Email Address</label>
                <div class="input-wrap">
                    <span class="field-icon">✉️</span>
                    <input type="email" id="email" name="email"
                           maxlength="150" required
                           placeholder="Enter your email address"
                           value="<?= e($row['email']) ?>">
                </div>
            </div>

            <div class="field">
                <label for="mobile">Mobile Number</label>
                <div class="input-wrap">
                    <span class="field-icon">📱</span>
                    <input type="tel" id="mobile" name="mobile"
                           pattern="[0-9]{10}" minlength="10" maxlength="10"
                           inputmode="numeric" required
                           placeholder="10-digit mobile number"
                           value="<?= e($row['mobile']) ?>">
                </div>
            </div>

            <div class="field">
                <label for="username">Username</label>
                <div class="input-wrap">
                    <span class="field-icon">🔑</span>
                    <input type="text" id="username" name="username"
                           maxlength="50" required
                           placeholder="Choose a username"
                           value="<?= e($row['username']) ?>">
                </div>
                <p class="username-note">Your username may be used when signing in.</p>
            </div>

            <div class="buttons">
                <a href="profile.php" class="btn btn-secondary">← Cancel</a>
                <button type="submit" class="btn btn-primary">✓ Update Profile</button>
            </div>
        </form>

        <a href="changepassword.php" class="password-link">
            🔒 Change Password <span>→</span>
        </a>
    </div>

    <!-- Footer -->
    <div class="footer">
        🔐 Keep your account information accurate and secure.
    </div>
</div>

<script>
document.getElementById("profileForm").addEventListener("submit", function(event) {
    const mobile = document.getElementById("mobile").value.trim();

    if (!/^[0-9]{10}$/.test(mobile)) {
        event.preventDefault();
        alert("Please enter a valid 10-digit mobile number.");
    }
});
</script>
</body>
</html>
