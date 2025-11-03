<?php
session_start();
if(!isset($_SESSION['username']))
{
    header("location:login.php");   
}
elseif($_SESSION['usertype']=='admin'){
    header("location:login.php");      
}

$server="localhost";
$username="root";
$password="";
$dbname="schoolproject";

$con= new mysqli($server, $username, $password, $dbname);

$name = $_SESSION['username'];
if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $sql = "UPDATE user SET 
            email = '$email',
            phone = '$phone',
            password = '$password'
            WHERE username = '$name' ";

    if ($con->query($sql) === TRUE) {
        echo "<script>alert('Student updated successfully!'); window.location='student_profile.php';</script>";
        exit;
    } else {
        echo "Error updating record: " . $con->error;
    }
}

$sql = "SELECT * FROM user WHERE username = '$name' ";
$result = $con->query($sql);
$row = $result->fetch_assoc();
?>

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admins.css">
    <title>Student Dashboard</title>
    <style type="text/css">
        *{
            padding: 1px;
            margin: 0px;
        }
        label{
            display: inline-block;
            text-align:center;
            width: 100px;
            padding-top: 10px;
            padding-bottom: 10px;
        }
        .div_deg{
            background-color: skyblue;
            width: 500px;
            padding-top: 70px;
            padding-bottom: 70px;
        }
    </style>
</head>
<body>
    <header class="header">
        <a href="">Student Dashboard</a>
        <div class="logout">
            <a href="logout.php">Logout</a>
        </div>

</header>
<aside>
    <ul>
        <li>
            <a href="student_profile.php">My Profile</a>
        </li>
        <li>
            <a href="">My Courses</a>
        </li>
        <li>
            <a href="">My Results</a>
        </li>
    </ul>
    <div class ="content">
        <center>
            <h1>Update Profile</h1>
        <form action="#" method="POST">
            <div class="div_deg">
            <div>
                <label for="">Email</label>
                <input type="email" name="email" value="<?php echo $row['email']; ?>">
            </div>
            <div>
                <label for="">Phone</label>
                <input type="text" name="phone" value="<?php echo $row['phone']; ?>">
            </div>
            <div>
                <label for="">Password</label>
                <input type="text" name="password" value="<?php echo $row['password']; ?>">
            </div>
            <div>
                <input type="submit" name="update_profile">
            </div>

            </div>
        </form>
        </center>
    </div>
</aside>
</body>
</html>