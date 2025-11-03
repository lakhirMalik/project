<?php
$server = "localhost";
$username = "root";
$password = "";
$dbname = "schoolproject";

$con = new mysqli($server, $username, $password, $dbname);

$sql = "SELECT * FROM admission";

$result = $con->query($sql);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admins.css">
    <title>Admission</title>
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
    <div>
        <center>
        <h1>Applied For Admission</h1>
        <br>
        <table border="1">
            <tr>
                <th style="padding: 20px; fontsize: 15px;">ID</th>
                <th style="padding: 20px; fontsize: 15px;">name</th>
                <th style="padding: 20px; fontsize: 15px;">Email</th>
                <th style="padding: 20px; fontsize: 15px;">Phone</th>
                <th style="padding: 20px; fontsize: 15px;">Message</th>
            </tr>
            <?php
                while($row=$result->fetch_assoc()){
            echo "<tr>";
                echo "<td style='padding: 20px;'>".$row["id"]."</td>";
                echo "<td style='padding: 20px;'>".$row["name"]."</td>";
                echo "<td style='padding: 20px;'>".$row["email"]."</td>";
                echo "<td style='padding: 20px;'>".$row["phone"]."</td>";
                echo "<td style='padding: 20px;'>".$row["message"]."</td>";
                
            echo"</tr>";
                }

                ?>
        </table>
            </center>
    </div>
</body>
</html>