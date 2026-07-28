<?php

	$conn=mysqli_connect("localhost","root","","expense_db");

	$result=mysqli_query($conn,"SELECT * FROM expense");

?>

<html>

	<head>

	<title>View Expense</title>

	<style>

		body{
			margin:0;
			padding:40px;
			font-family:Arial,sans-serif;
			background:linear-gradient(135deg,#4facfe,#00f2fe);
		}

		.container{
			width:95%;
			max-width:1200px;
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
			color:#333;
			margin-bottom:25px;
			font-size:32px;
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

		table{
			width:100%;
			border-collapse:collapse;
		}

		th{
			background:#0d6efd;
			color:white;
			padding:12px;
		}

		td{
			padding:12px;
			text-align:center;
			border-bottom:1px solid #ddd;
		}

		tr:nth-child(even){
			background:#f8f9fa;
		}

		tr:hover{
			background:#eaf4ff;
			transition:background .25s ease;
		}

		tbody tr, table tr:not(:first-child){
			animation:rowIn .4s ease-out both;
		}

		table tr:nth-child(2){ animation-delay:.05s; }
		table tr:nth-child(3){ animation-delay:.1s; }
		table tr:nth-child(4){ animation-delay:.15s; }
		table tr:nth-child(5){ animation-delay:.2s; }
		table tr:nth-child(6){ animation-delay:.25s; }
		table tr:nth-child(7){ animation-delay:.3s; }
		table tr:nth-child(8){ animation-delay:.35s; }
		table tr:nth-child(9){ animation-delay:.4s; }
		table tr:nth-child(10){ animation-delay:.45s; }
		table tr:nth-child(n+11){ animation-delay:.5s; }

		@keyframes rowIn{

			from{
				opacity:0;
				transform:translateX(-15px);
			}

			to{
				opacity:1;
				transform:translateX(0);
			}

		}

		a{
			text-decoration:none;
			color:white;
			padding:8px 15px;
			border-radius:6px;
			font-weight:bold;
			transition:all .25s ease;
			display:inline-block;
		}

		a[href*="editexpense"]{
			background:#198754;
		}

		a[href*="deleteexpense"]{
			background:#dc3545;
		}

		a[href*="editexpense"]:hover{
			background:#157347;
			transform:translateY(-2px);
			box-shadow:0 6px 14px rgba(0,0,0,.2);
		}

		a[href*="deleteexpense"]:hover{
			background:#bb2d3b;
			transform:translateY(-2px);
			box-shadow:0 6px 14px rgba(0,0,0,.2);
		}

		.back{
			display:inline-block;
			margin-top:20px;
			background:#6c757d;
			padding:10px 20px;
		}

		.back:hover{
			background:#495057;
			transform:translateY(-2px);
			box-shadow:0 6px 14px rgba(0,0,0,.2);
		}

	</style>

	</head>

	<body>

		<div class="container">

		<h2>Expense List</h2>

		<table>

		<tr>
			<th>ID</th>
			<th>Name</th>
			<th>Amount</th>
			<th>Category</th>
			<th>Date</th>
			<th>Edit</th>
			<th>Delete</th>
		</tr>

		<?php

			while($row=mysqli_fetch_assoc($result))
			{

			echo "<tr>";

			echo "<td>".$row['id']."</td>";
			echo "<td>".$row['ename']."</td>";
			echo "<td>".$row['amount']."</td>";
			echo "<td>".$row['category']."</td>";
			echo "<td>".$row['edate']."</td>";

			echo "<td><a href='editexpense.php?id=".$row['id']."'>Edit</a></td>";

			echo "<td><a href='deleteexpense.php?id=".$row['id']."'>Delete</a></td>";

			echo "</tr>";

			}

		?>

		</table>

		<br>

		<a href="dashboard.php" class="back">⬅ Back to Dashboard</a>

		</div>

	</body>

</html>