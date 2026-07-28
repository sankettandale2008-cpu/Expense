<?php
$conn=mysqli_connect("localhost","root","","expense_db");

$id=$_GET['id'];

$result=mysqli_query($conn,"SELECT * FROM expense WHERE id=$id");
$row=mysqli_fetch_assoc($result);
?>

<html>
	<head>
		<style>

			body{
				margin:0;
				padding:40px;
				font-family:Arial,sans-serif;
				background:linear-gradient(135deg,#4facfe,#00f2fe);
			}

			.container{
				width:400px;
				margin:auto;
				background:white;
				padding:30px;
				border-radius:15px;
				box-shadow:0 10px 30px rgba(0,0,0,.2);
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
				text-align:center;
				color:white;
				background:#0d6efd;
				padding:15px;
				border-radius:10px;
				margin-bottom:20px;
				animation:fadeIn .8s ease;
			}

			@keyframes fadeIn{

				from{
					opacity:0;
				}

				to{
					opacity:1;
				}

			}

			input[type=text],
			input[type=date]{
				width:100%;
				padding:12px;
				margin-top:8px;
				margin-bottom:18px;
				border:1px solid #ccc;
				border-radius:6px;
				font-size:16px;
				transition:all .3s ease;
			}

			input[type=text]:focus,
			input[type=date]:focus{
				border:2px solid #0d6efd;
				transform:translateY(-2px);
				box-shadow:0 8px 18px rgba(13,110,253,.15);
				outline:none;
			}

			input[type=submit]{
				width:100%;
				padding:12px;
				background:#198754;
				color:white;
				border:none;
				border-radius:6px;
				font-size:18px;
				cursor:pointer;
				font-weight:bold;
				transition:all .3s ease;
			}

			input[type=submit]:hover{
				background:#157347;
				transform:translateY(-3px);
				box-shadow:0 10px 20px rgba(0,0,0,.25);
			}

			input[type=submit]:active{
				transform:scale(.98);
			}

			label{
				font-weight:bold;
				color:#333;
			}

		</style>
	</head>
	<body>
		<div class="container">

			<h2>Edit Expense</h2>

			<form action="updateexpense.php" method="post">

				<input type="hidden" name="id" value="<?php echo $row['id']; ?>">

				Expense Name:
				<input type="text" name="ename" value="<?php echo $row['ename']; ?>"><br><br>

				Amount:
				<input type="text" name="amount" value="<?php echo $row['amount']; ?>"><br><br>

				Category:
				<input type="text" name="category" value="<?php echo $row['category']; ?>"><br><br>

				Date:
				<input type="date" name="edate" value="<?php echo $row['edate']; ?>"><br><br>

				<input type="submit" value="Update">

			</form>
		</div>
	</body>
</html>