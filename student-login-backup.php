<?php
session_start();
include('includes/dbconn.php');
if(isset($_POST['login'])){
$email=$_POST['email'];
$password=$_POST['password'];
$password = md5($password);
$stmt=$mysqli->prepare("SELECT email,password,id FROM userregistration WHERE email=? and password=? ");
    $stmt->bind_param('ss',$email,$password);
    $stmt->execute();
    $stmt -> bind_result($email,$password,$id);
    $rs=$stmt->fetch();
     $stmt->close();
    $_SESSION['id']=$id;
    $_SESSION['login']=$email;
    if($rs){
        header("location:student/dashboard.php");
    } else {
        echo "<script>alert('Sorry, Invalid Username/Email or Password!');</script>";
    }
}
?>
<!DOCTYPE html>
<html dir="ltr" lang="en">
... [original content preserved]

