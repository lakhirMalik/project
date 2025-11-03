<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("location:login.php");
} elseif ($_SESSION['usertype'] == 'student') {
    header("location:login.php");
}

$server = "localhost";
$username = "root";
$password = "";
$dbname = "schoolproject";

$con = new mysqli($server, $username, $password, $dbname);

if ($con->connect_error) {
    die("Connection failed: " . $con->connect_error);
}

$id = $_GET['id'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = $_POST['password'];

    $sql = "UPDATE user SET 
            username = '$name',
            email = '$email',
            phone = '$phone',
            password = '$password'
            WHERE id = $id";

    if ($con->query($sql) === TRUE) {
        echo "<script>alert('Student updated successfully!'); 
        window.location='update_student.php';</script>";
        exit;
    } else {
        echo "Error updating record: " . $con->error;
    }
}

$sql = "SELECT * FROM user WHERE id = $id";
$result = $con->query($sql);
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admins.css">
    <title>Admin Dashboard</title>
    <style type="text/css">
        label {
           display: inline-block;
           width: 100px;
           text-align: right;
           padding-top: 10px; 
           padding-bottom: 10px;
        }
        .div_deg {
            background-color: skyblue;
            width: 400px;
            padding-bottom: 70px;
            padding-top: 70px;
            border-radius: 10px;
            box-shadow: 0 0 10px gray;
        }
        input[type="text"], input[type="email"] {
            width: 60%;
            padding: 5px;
            border-radius: 5px;
            border: 1px solid #aaa;
        }
        input[type="submit"] {
            margin-top: 20px;
            padding: 8px 20px;
            border: none;
            background-color: darkblue;
            color: white;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: royalblue;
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
            <h1>Update Student</h1> 
            <div class="div_deg">
                <form action="" method="POST">
                    <div>
                        <label>Username</label>
                        <input type="text" name="name" value="<?php echo $row['username']; ?>">
                    </div>
                    <div>
                        <label>Email</label>
                        <input type="email" name="email" value="<?php echo $row['email']; ?>">
                    </div>
                    <div>
                        <label>Phone</label>
                        <input type="text" name="phone" value="<?php echo $row['phone']; ?>">
                    </div>
                    <div>
                        <label>Password</label>
                        <input type="text" name="password" value="<?php echo $row['password']; ?>">
                    </div>
                    <div>
                        <input type="submit" name="update" value="Update">
                    </div>
                </form>
            </div>
        </center>
    </div>
</body>
</html>
