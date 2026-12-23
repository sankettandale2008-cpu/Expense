<?php

    $conn=mysqli_connect("localhost","root","","expense_db");

    $id=$_GET['id'];

    mysqli_query($conn,"DELETE FROM expense WHERE id='$id'");

    header("Location: adminexpenses.php");
    exit();

?>