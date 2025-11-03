<?php
error_reporting(0);
session_start();
$server="localhost";
$username="root";
$password = "";
$dbname="schoolproject";
$con = new mysqli($server, $username, $password, $dbname);

if($con->connect_error){
    die("Connection failed " . $con->connect_error);
}

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM user where username='".$name."' AND
    password ='".$password."' ";

    $result = mysqli_query($con,$sql);
   
    $row = mysqli_fetch_array($result);

    if($row["usertype"] == "student"){
        $_SESSION['username'] = $name;
        $_SESSION['usertype']="student";
        header("location:studenthome.php");
    }
    elseif($row["usertype"] == "admin"){
        $_SESSION['username'] = $name;
        $_SESSION['usertype']="admin";
        header("location:adminhome.php");
    }
    else{
        $message= "the username and password doesn't match!";
        $_SESSION['loginMessage']=$message;
        header("location:login.php");
    }
}
?>