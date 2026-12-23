<?php
    session_start();

    $conn=mysqli_connect("localhost","root","","expense_db");

    $login=$_POST['login'];
    $password=$_POST['password'];

    $admin=mysqli_query($conn,"SELECT * FROM admin
    WHERE username='$login' AND password='$password'");

    if(mysqli_num_rows($admin)>0)
    {
        $row=mysqli_fetch_assoc($admin);
        $_SESSION['admin']=$row['username'];

        header("Location: admindashboard.php");
        exit();
    }

    $user=mysqli_query($conn,"SELECT * FROM user
    WHERE username='$login' OR email='$login' OR mobile='$login'");

    if(mysqli_num_rows($user)>0)
    {
        $row=mysqli_fetch_assoc($user);

        // Support both hashed passwords (new registrations) and old plain-text passwords.
        $password_ok = password_verify($password, $row['password'])
            || hash_equals((string)$row['password'], (string)$password);

        if($password_ok)
        {
            $_SESSION['username']=$row['username'];
            $_SESSION['user_id']=$row['id'];

            header("Location: dashboard.php");
            exit();
        }
    }

    echo "<script>
    alert('Invalid Username or Password');
    window.location='login.html';
    </script>";
?>