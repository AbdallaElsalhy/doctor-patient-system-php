<?php
	include "connect.php";
	session_start();
	if(isset($_SESSION['doctor_id']) && isset($_SESSION['doctor_name'])){
		header("location:about.html");
		exit();
	}
	if($_SERVER['REQUEST_METHOD']=='POST'){
		$doctor_user_name=$_POST['doctor_user_name'];
		$password=$_POST['password'];
		$hash_pass=sha1($password);
		$statment=$db->prepare("SELECT user_name,password,id FROM doctor WHERE user_name=? AND password=? LIMIT 1");
		$statment->execute(array($doctor_user_name,$hash_pass));
		$data=$statment->fetch();
		$count=$statment->rowcount();
		if($count>0){
			$_SESSION['doctor_id']=$data['id'];
			$_SESSION['doctor_name']=$data['user_name'];
			header("location:index.php");
			exit();
		}	
	}
?>
<head>
	<title>LOGIN</title>
	<meta charset="utf-8">
		<link rel="stylesheet"href="css/login_doctor.css">
</head>
<body>
	<form action="<?php $_SERVER['PHP_SELF']; ?>" method="POST">
		<legend>Doctor Login</legend>
		<label></label>
		<input type ="text" Name="doctor_user_name" placeholder="Name...." required> <br>
		<label></label>
		<input  type ="Password" name="password" placeholder="Password...." required> <br>
		<a href="doctor0html.html"><input id="loa" type="submit" value="Login" name="login"></a>
		
		</form>
		
	</body>		