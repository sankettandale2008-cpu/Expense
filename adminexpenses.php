<?php

    $conn=mysqli_connect("localhost","root","","expense_db");

    if(isset($_GET['user_id']))
    {
        $user_id=$_GET['user_id'];

        $result=mysqli_query($conn,"SELECT * FROM expense
        WHERE user_id='$user_id'");

        $title="User Expenses";
    }
    else
    {
        $result=mysqli_query($conn,"SELECT * FROM expense");

        $title="All Expenses";
    }

?>

<html>

    <head>

        <title>Admin Expenses</title>

        <style>

            *{
                margin:0;
                padding:0;
                box-sizing:border-box;
                font-family:'Segoe UI',sans-serif;
            }

            body{
                background:linear-gradient(135deg,#0f4c81,#00c6ff);
                padding:40px;
            }

            .container{
                width:95%;
                max-width:1200px;
                margin:auto;
                background:#fff;
                padding:30px;
                border-radius:20px;
                box-shadow:0 15px 35px rgba(0,0,0,.25);
            }

            h2{
                background:#0d6efd;
                color:#fff;
                text-align:center;
                padding:15px;
                border-radius:12px;
                margin-bottom:25px;
                font-size:30px;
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

            a{
                text-decoration:none;
                color:white;
                padding:8px 15px;
                border-radius:8px;
                font-weight:bold;
            }

            .delete{
                background:#dc3545;
            }

            .delete:hover{
                background:#bb2d3b;
            }

            .back{
                display:inline-block;
                margin-top:20px;
                background:#0d6efd;
            }

        </style>

    </head>

    <body>

        <div class="container">

            <h2><?php echo $title; ?></h2>

            <table>

                <tr>

                    <th>ID</th>
                    <th>Name</th>
                    <th>Amount</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Delete</th>

                </tr>

                <?php

                    while($row=mysqli_fetch_assoc($result))
                    {

                    echo "<tr>";

                    echo "<td>".$row['id']."</td>";

                    echo "<td>".$row['ename']."</td>";

                    echo "<td>₹".$row['amount']."</td>";

                    echo "<td>".$row['category']."</td>";

                    echo "<td>".$row['edate']."</td>";

                    echo "<td>
                    <a class='delete' href='admindeleteexpense.php?id=".$row['id']."'>Delete</a>
                    </td>";

                    echo "</tr>";

                    }

                ?>

            </table>

            <a href="viewusers.php" class="back">⬅ Back to Users</a>

        </div>

    </body>

</html>