
<?php
session_start();

$conn = mysqli_connect("localhost", "root", "", "expense_db");

if (!$conn) {
    die("Database connection failed. Please check XAMPP MySQL.");
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: profile.php");
    exit();
}

// Get form values
$id       = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$fullname = trim($_POST["fullname"] ?? "");
$email    = trim($_POST["email"] ?? "");
$mobile   = trim($_POST["mobile"] ?? "");
$username = trim($_POST["username"] ?? "");

// Validate input
if (!$id || $fullname === "" || $email === "" ||
    $mobile === "" || $username === "") {
    $_SESSION["profile_message"] = [
        "type" => "error",
        "text" => "Please fill in all fields correctly."
    ];

    header("Location: profile.php");
    exit();
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION["profile_message"] = [
        "type" => "error",
        "text" => "Please enter a valid email address."
    ];

    header("Location: profile.php");
    exit();
}

// Check whether email or username belongs to another user
$check = mysqli_prepare(
    $conn,
    "SELECT id FROM user WHERE (email = ? OR username = ?) AND id != ?"
);

mysqli_stmt_bind_param($check, "ssi", $email, $username, $id);
mysqli_stmt_execute($check);
$duplicate = mysqli_stmt_get_result($check);

if (mysqli_num_rows($duplicate) > 0) {
    $_SESSION["profile_message"] = [
        "type" => "error",
        "text" => "Email or username is already registered."
    ];

    mysqli_stmt_close($check);
    mysqli_close($conn);

    header("Location: profile.php");
    exit();
}

mysqli_stmt_close($check);

// Update profile
$stmt = mysqli_prepare(
    $conn,
    "UPDATE user
     SET fullname = ?, email = ?, mobile = ?, username = ?
     WHERE id = ?"
);

mysqli_stmt_bind_param(
    $stmt,
    "ssssi",
    $fullname,
    $email,
    $mobile,
    $username,
    $id
);

if (mysqli_stmt_execute($stmt)) {

    // Update the session username if the logged-in user edited their profile
    if (isset($_SESSION["user_id"]) &&
        (int)$_SESSION["user_id"] === (int)$id) {
        $_SESSION["username"] = $username;
    }

    $_SESSION["profile_message"] = [
        "type" => "success",
        "text" => "Your profile has been updated successfully!"
    ];

} else {
    $_SESSION["profile_message"] = [
        "type" => "error",
        "text" => "Unable to update your profile. Please try again."
    ];
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

header("Location: profile.php");
exit();
?>
