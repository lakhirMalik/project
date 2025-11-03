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

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];
    $usertype="student";

    $sql = "INSERT INTO user
    (username,email,phone,usertype,password)
    VALUES('$username','$email','$phone','$usertype','$password')";

    $result=$con->query($sql);
    if($con->query($sql)===TRUE){
        echo "<h3>Data Uploaded Successfully!</h3>";
    }
    else{
        echo "Error:" .$con->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admins.css">
   <style type="text/css">
    label{
        display:inline-block;
        /* text-align:right; */
        width: 100%;
        padding-top: 10px;
        padding-bottom:10px;
    }
    .div_deg{
        background-color:skyblue;
        width:400px;
        padding-top:70px;
        padding-bottom:70px;
    }
   </style>
    <title>Admin Dashboard</title>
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
    <center>
   <h1>Add Student</h1> 
   <div class="div_deg">
    <form action="#" method="POST">
        <div>
            <label for="">Username</label>
            <input type="text" name="name">
        </div>
        <div>
            <label for="">Email</label>
            <input type="email" name="email">
        </div>
        <div>
            <label for="">Phone</label>
            <input type="number" name="phone">
        </div>
        <div>
            <label for="">Password</label>
            <input type="text" name="password">
        </div>
        <div>
            <input class="bt" type="submit" name="add_student" value="Add student">
        </div>
    </form>
   </div>
   </center>
</div>
</body>
</html>