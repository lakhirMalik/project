<?php
$server="localhost";
$username="root";
$password="";
$dbname="schoolproject";

$con = new mysqli($server, $username, $password, $dbname);

if($con->connect_error){
    die("connection error" . $con->connect_error);
}
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $message = $_POST['message'];

    $sql="INSERT INTO admission(name,email,phone,message)
    VALUES
    ('$name','$email','$phone', '$message')";

    $result = $con->query($sql);

    if($con->query($sql)=== TRUE){
        echo "<script>alert('Student updated successfully!'); window.location='index.php';</script>";
        exit;
    }
    else{
        echo "Apply Failed";
    }
}
?>