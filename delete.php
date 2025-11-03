<?php
$server="localhost";
$username="root";
$password="";
$dbname="schoolproject";

$con= new mysqli($server, $username, $password, $dbname);

$id= $_GET['id'];
$sql = "DELETE FROM user where id =$id";
$result=$con->query($sql);
if($result){
    header("location:view_student.php");
}
?>