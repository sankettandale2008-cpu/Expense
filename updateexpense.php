
<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "expense_db");

if (!$conn) {
    die("Database connection failed. Please check XAMPP MySQL.");
}

// Check login session
if (!isset($_SESSION['user_id'])) {
    header("Location: login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: viewexpense.php");
    exit();
}

$user_id = (int)$_SESSION['user_id'];

$id       = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);
$ename    = trim($_POST['ename'] ?? '');
$amount   = $_POST['amount'] ?? '';
$category = trim($_POST['category'] ?? '');
$edate    = $_POST['edate'] ?? '';

// Validate submitted values
if (
    !$id ||
    $ename === '' ||
    !is_numeric($amount) ||
    (float)$amount <= 0 ||
    $category === '' ||
    $edate === ''
) {
    $_SESSION['expense_message'] = [
        'type' => 'error',
        'text' => 'Invalid expense details. Please check all fields.'
    ];

    header("Location: viewexpense.php");
    exit();
}

// Verify the date format
$date = DateTime::createFromFormat('!Y-m-d', $edate);

if (!$date || $date->format('Y-m-d') !== $edate) {
    $_SESSION['expense_message'] = [
        'type' => 'error',
        'text' => 'Please enter a valid expense date.'
    ];

    header("Location: viewexpense.php");
    exit();
}

// Update only the logged-in user's expense
$stmt = mysqli_prepare(
    $conn,
    "UPDATE expense
     SET ename = ?, amount = ?, category = ?, edate = ?
     WHERE id = ? AND user_id = ?"
);

$amount_value = (float)$amount;

mysqli_stmt_bind_param(
    $stmt,
    "sdssii",
    $ename,
    $amount_value,
    $category,
    $edate,
    $id,
    $user_id
);

if (mysqli_stmt_execute($stmt)) {
    if (mysqli_stmt_affected_rows($stmt) > 0) {
        $_SESSION['expense_message'] = [
            'type' => 'success',
            'text' => 'Expense updated successfully!'
        ];
    } else {
        $_SESSION['expense_message'] = [
            'type' => 'info',
            'text' => 'No changes made, or the expense was not found.'
        ];
    }
} else {
    $_SESSION['expense_message'] = [
        'type' => 'error',
        'text' => 'Unable to update the expense. Please try again.'
    ];
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

header("Location: viewexpense.php");
exit();
?>
