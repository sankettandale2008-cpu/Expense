<?php
session_start();

$conn = mysqli_connect("localhost","root","","expense_db");

$login = $_POST['login'];
$password = $_POST['password'];

$sql = "SELECT * FROM user
WHERE (username='$login' OR email='$login' OR mobile='$login')
AND password='$password'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result)>0)
{
    $row = mysqli_fetch_assoc($result);
    $_SESSION['username'] = $row['username'];

    header("Location: dashboard.php");
    exit();
}
else
{
    echo "<script>
    alert('Invalid Username or Password');
    window.location='login.html';
    </script>";
}
?>