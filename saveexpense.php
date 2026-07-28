<?php

$conn = mysqli_connect("localhost","root","","expense_db");

$ename = $_POST['ename'];
$amount = $_POST['amount'];
$category = $_POST['category'];
$edate = $_POST['edate'];

$sql = "INSERT INTO expense(ename,amount,category,edate)
VALUES('$ename','$amount','$category','$edate')";

mysqli_query($conn,$sql);

?>

<html>

<head>

<title>Expense Added</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial,sans-serif;
}

body{
    background:linear-gradient(135deg,#4facfe,#00f2fe);
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

.box{
    width:420px;
    background:white;
    padding:35px;
    border-radius:15px;
    text-align:center;
    box-shadow:0 10px 30px rgba(0,0,0,.25);
    animation:fadeInUp .6s ease-out;
}

@keyframes fadeInUp{

    from{
        opacity:0;
        transform:translateY(30px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }

}

h2{
    color:#198754;
    margin-bottom:15px;
    animation:popIn .5s ease-out .1s both;
}

@keyframes popIn{

    from{
        opacity:0;
        transform:scale(.7);
    }

    to{
        opacity:1;
        transform:scale(1);
    }

}

p{
    color:#555;
    margin-bottom:25px;
    font-size:18px;
    animation:fadeIn .8s ease .2s both;
}

@keyframes fadeIn{

    from{
        opacity:0;
    }

    to{
        opacity:1;
    }

}

a{
    display:block;
    text-decoration:none;
    color:white;
    padding:12px;
    margin-top:15px;
    border-radius:8px;
    font-weight:bold;
    transition:all .3s ease;
}

a:hover{
    transform:translateY(-3px);
    box-shadow:0 10px 20px rgba(0,0,0,.2);
}

a:active{
    transform:scale(.98);
}

.view{
    background:#0d6efd;
}

.dashboard{
    background:#6c757d;
}

.view:hover{
    background:#084298;
}

.dashboard:hover{
    background:#495057;
}

</style>

</head>

<body>

<div class="box">

<h2>✅ Expense Added Successfully</h2>

<p>Your expense has been saved successfully.</p>

<a href="viewexpense.php" class="view">📋 View Expense</a>

<a href="dashboard.php" class="dashboard">🏠 Back to Dashboard</a>

</div>

</body>

</html>