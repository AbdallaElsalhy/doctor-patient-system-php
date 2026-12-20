<?php
	include 'connect.php';
	session_start();
	if($_SERVER['REQUEST_METHOD'] == 'POST'){
		$patient_password1=$_POST['patient_password1'];
		$patient_password2=$_POST['patient_password2'];
		if($patient_password1 == $patient_password2){
			$hashed_password=sha1($patient_password1);
			$patient_full_name=$_POST['patient_full_name'];
			$patient_name=$_POST['patient_name'];
			$patient_phone=$_POST['patient_phone'];
			$patient_age=$_POST['patient_age'];
			$patient_gender=$_POST['patient_gender'];
			$patient_email=$_POST['patient_email'];
			$statement=$db->prepare("INSERT INTO patient (user_name,password,full_name,phone,age,gender,email) VALUES (:zuser_name,:zpassword,:zfull_name,:zphone,:zage,:zgender,:zemail)");
			$statement->execute(array( 'zuser_name'=>$patient_name,'zpassword'=>$hashed_password,'zfull_name'=>$patient_full_name,'zphone'=>$patient_phone,'zage'=>$patient_age,'zgender'=>$patient_gender ,'zemail'=>$patient_email));
			$count=$statement->rowcount();
			if($count>0){
				$_SESSION['patient_name']=$patient_name; ?>
				<script>alert('Registration process is success <?php header("refresh:1;url=log_in_patient.php"); ?>');</script>
			<?php exit(); }
		}else{?>
			<script>alert('your passwords is not identecal......try again');</script>
		<?php }
	}
?>
<head>
	<title>REGISTRATION</title>
	<meta charset="utf-8">
	<link rel="stylesheet"href="css/registration.css">
</head>
<body>
	<form action="<?php $_SERVER['PHP_SELF']; ?>" method="POST">
		<legend style=" margin-top:25px; padding-bottom:20px; " >Registration</legend>
		<label></label>
		<input type="text" name="patient_full_name" placeholder="Full Name...." required><br>
		<label></label>
		<input type="text" name="patient_name" placeholder="User Name...." required><br>
		<label></label>
		<input type="email" name="patient_email" placeholder="E-Mail...." required><br>
		<label></label>
		<input type="text" name="patient_phone" placeholder="Phone...." required><br>
		<label></label>
		<input id="ag" type="number" name="patient_age" placeholder="Age...." minlength="12" maxlength="100" required><br>
		<label></label>
		<input type="password" name="patient_password1" placeholder="Password...." minlength="2" required><br>
		<label></label>
		<input type="password" name="patient_password2" placeholder="Confirm Password...." minlength="2" required><br>
		<label></label>
		<input type="radio" name="patient_gender" value="male" checked><span>Male</span>
		<input id="e1" type="radio" name="patient_gender" value="female" ><span>Female</span><br>
		<input id="loa" type="submit" value="register" name="register">
	</form>
</body>