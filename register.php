
<?php
$conn = mysqli_connect("localhost", "root", "", "expense_db");

if (!$conn) {
    die("Database connection failed.");
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: register.html");
    exit();
}

$fullname = trim($_POST['fullname'] ?? '');
$email    = trim($_POST['email'] ?? '');
$mobile   = trim($_POST['mobile'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

if ($fullname == '' || $email == '' || $mobile == '' ||
    $username == '' || $password == '') {

    echo "<script>alert('Please fill in all fields.');
    window.location='register.html';</script>";
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "<script>alert('Enter a valid email address.');
    window.location='register.html';</script>";
    exit();
}

// Check duplicate email
$stmt = mysqli_prepare($conn, "SELECT id FROM user WHERE email = ?");
mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    echo "<script>alert('This email is already registered.');
    window.location='register.html';</script>";
    exit();
}

// Check duplicate username
$stmt = mysqli_prepare($conn, "SELECT id FROM user WHERE username = ?");
mysqli_stmt_bind_param($stmt, "s", $username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

if (mysqli_num_rows($result) > 0) {
    echo "<script>alert('This username is already registered.');
    window.location='register.html';</script>";
    exit();
}

// Insert user
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = mysqli_prepare($conn,
    "INSERT INTO user (fullname, email, mobile, username, password)
     VALUES (?, ?, ?, ?, ?)"
);

mysqli_stmt_bind_param($stmt, "sssss",
    $fullname, $email, $mobile, $username, $hashed_password
);

if (mysqli_stmt_execute($stmt)) {
    echo "<script>alert('Registration successful!');
    window.location='login.html';</script>";
} else {
    echo "<script>alert('Registration failed. Please try again.');
    window.location='register.html';</script>";
}

mysqli_close($conn);
?>
