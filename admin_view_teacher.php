<?php
session_start();

if (empty($_SESSION['username'])) {
    header("location:login.php");
    exit;
} else if ($_SESSION['usertype'] == 'student') {
    header("location:login.php");
    exit;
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
        .table_th{
            padding: 20px;
            font-size: 20px;
        }
        .table_td{
            padding: 20px;
            background-color: skyblue;
        }
        .content{
            padding-right: 60px;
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
        <li><a href="admission.php">Admission</a></li>
        <li><a href="add_student.php">Add Student</a></li>
        <li><a href="view_student.php">View Student</a></li>
        <li><a href="admin_add_teacher.php">Add Teacher</a></li>
        <li><a href="admin_view_teacher.php">View Teacher</a></li>
        <li><a href="">Add Courses</a></li>
        <li><a href="">View Courses</a></li>
    </ul>
</aside>

<div class="content">
    <center>
        <h1>View All Teacher Data</h1> 
        <br><br>
        <form action="admin_view_teacher.php" method="get">
        <input type="text" name="search_text">
        <input type="submit" name="search" value="Search Teacher Name">
    </form>
    </center>
    <br><br>
</div>
</body>
</html>

<?php
$server = "localhost";
$username = "root";
$password = "";
$dbname = "schoolproject";

$con = new mysqli($server, $username, $password, $dbname);

if(isset($_GET['search'])){
    $text=$_GET['search_text'];
    $sql="SELECT * FROM teacher WHERE name LIKE '{%$text%}' ";
    $result=$con->query($sql);

}
else{
    $sql="SELECT * FROM teacher";
}
// $result->$con->query($sql);
    $result=$con->query($sql);

$sql = "SELECT * FROM teacher";
$result = $con->query($sql);

if (!empty($_GET['id'])) {
    $id = $_GET['id'];
    $delete = "DELETE FROM teacher WHERE id = $id";
    $con->query($delete);
}

echo "<center>";
echo "<table border='1'>";
echo "<tr>
        <th class='table_th'>Teacher Name</th>
        <th class='table_th'>About Teacher</th>
        <th class='table_th'>Image</th>
        <th class='table_th'>Delete</th>
      </tr>";

while ($row = $result->fetch_assoc()) { 
    echo "<tr>";
    echo "<td class='table_td'>".$row["name"]."</td>";
    echo "<td class='table_td'>".$row["description"]."</td>";
    echo "<td class='table_td'><img src='".$row["image"]."' height='100px' width='100px'></td>";
    echo "<td class='table_td'>
            <a onclick=\"return confirm('Are You Sure to Delete this?');\" 
            href='admin_view_teacher.php?id=".$row["id"]."'>Delete</a>
          </td>";
    echo "</tr>";
}
echo "</table>";
echo "</center>";
?>
