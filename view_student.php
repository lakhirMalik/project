<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admins.css">
    <title>Admin Dashboard</title>
    <style type="text/css">
        .table_th{
            padding: 20px;
            font-size: 20px;
        }
        .table_td{
            padding:20px;
            background-color:skyblue;
        }

    </style>
</head>
<body>
    <header class="header">
        <a href="">Admin Dashboard</a>
        <div class="logout">
            <a href="logout.php">Logout</a>
        </div>

</header>
<aside>
    <ul>
        <li>
            <a href="admission.php">Admission</a>
        </li>
        <li>
            <a href="add_student.php">Add Student</a>
        </li>
        <li>
            <a href="view_student.php">View Student</a>
        </li>
        <li>
            <a href="admin_add_teacher.php">Add Teacher</a>
        </li>
        <li>
            <a href="admin_view_teacher.php">View Teacher</a>
        </li>
        <li>
            <a href="">Add Courses</a>
        </li>
        <li>
            <a href="">View Courses</a>
        </li>
    </ul>
</aside>
<div class="content">
   <h1>Student Data</h1> 
   
</div>
</body>
</html>
<?php
session_start();
if(!isset($_SESSION['username']))
{
    header("location:login.php");   
}
elseif($_SESSION['usertype']=='student'){
    header("location:login.php");      
}
$server="localhost";
$username="root";
$password="";
$dbname="schoolproject";

$con = new mysqli($server, $username, $password, $dbname);

$sql="SELECT * FROM user WHERE usertype='student' " ;
$result=$con->query($sql);

echo"<center>";

echo "<table border='1'>";
    echo "<tr>
        <th class ='table_th'>Username</th>
        <th class ='table_th'>Email</th>
        <th class ='table_th'>Phone</th>
        <th class ='table_th'>Password</th>
        <th class ='table_th'>Delete</th>
    </tr>";
    while($row=$result->fetch_assoc()){


    
   echo "<tr>";
    echo "<td class='table_td'>".$row["username"]."</td>";
    echo "<td class='table_td'>".$row["email"]."</td>";
    echo "<td class='table_td'>".$row["phone"]."</td>";
    echo "<td class='table_td'>".$row["password"]."</td>";
    echo "<td class='table_td'><a onclick=\"javascript:return confirm('Are You Sure to Delete this?');\" 
    href='delete.php?id=".$row["id"]."'>Delete</a></td>";
    echo "</tr>";
   
    }
echo "</table>";
echo"</center>";

?>