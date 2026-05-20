<?php
    session_start();
    include('../includes/dbconn.php');
    $login_error = '';
    if(isset($_POST['login'])){
    $username=$_POST['username'];
    $password=$_POST['password'];
    $password = md5($password);
    $stmt=$mysqli->prepare("SELECT username,email,password,id FROM admin WHERE (userName=? OR email=?) and password=? ");
		$stmt->bind_param('sss',$username,$username,$password);
		$stmt->execute();
		$stmt -> bind_result($user_name,$user_email,$user_password,$id);
		$rs=$stmt->fetch();
		if($rs){
			$_SESSION['id']=$id;
			$_SESSION['username']=$user_name;
			header("location:dashboard.php");
		} else {
			$login_error = "Invalid Username/Email or password";
		}
	}
?>
<! -- Current admin/index.php backup -->
