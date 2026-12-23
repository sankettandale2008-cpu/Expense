<?php
    $conn=mysqli_connect("localhost","root","","expense_db");

    $id=$_GET['id'];

    mysqli_query($conn,"DELETE FROM user WHERE id='$id'");

    header("Location: viewusers.php");
    exit();
?>