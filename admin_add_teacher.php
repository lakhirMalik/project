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
    $name = $_POST['name'];
    $description = $_POST['description'];
    $file = $_FILES['image']['name'];
    $tmp_name = $_FILES['image']['tmp_name'];
    $folder = "image/" . $file;
    if(move_uploaded_file($tmp_name, $folder)){
        $sql = "INSERT INTO teacher (name, description, image)
        VALUES 
        ('$name', '$description', '$folder')";
        
        if($con->query($sql) === TRUE){
            echo "<h3 style='color:green; text-align:center;'>Teacher Added Successfully!</h3>";
        } else {
            echo "<h3 style='color:red; text-align:center;'>Error: ".$con->error."</h3>";
        }
    } else {
        echo "<h3 style='color:red; text-align:center;'>Image upload failed!</h3>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admins.css">
    <title>Admin Dashboard</title>
    <style type="text/css">
    .div_deg{
        background-color: skyblue;
        padding-top: 70px;
        padding-bottom: 70px;
        width: 500px;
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
    <center>
   <h1>Add Teacher</h1> 
   <br>
   <div class="div_deg">
    <form action="#" method="POST" enctype="multipart/form-data">
        <div>
            <label for="">Teacher Name</label>
            <input type="text" name="name">
        </div>
        <br>
        <div>
            <label for="">Desription</label>
            <textarea name="description" id=""></textarea>
        </div>
        <br>
        <div>
            <label for="">Image</label>
            <input type="file" name="image">
        </div>
        <br>
        <div>
            <input type="submit" name="add_teacher" value="Add Teacher">
        </div>
    </form>
   </div>

   </center>
</div>
</body>
</html>