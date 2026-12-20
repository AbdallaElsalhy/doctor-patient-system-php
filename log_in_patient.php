<?php
    include 'connect.php';
    session_start();
    if(isset($_SESSION['patient_id']) && isset($_SESSION['patient_name']) ){
        header('location:about.html');
        exit();
    }
    if($_SERVER['REQUEST_METHOD']=='POST'){
        $patient_user_name=$_POST['patient_user_name'];
        $password=$_POST['password'];
        $hash_password=sha1($password);
        $statment=$db->prepare("SELECT * FROM patient WHERE user_name=? AND password=? LIMIT 1");
        $statment->execute(array($patient_user_name,$hash_password));
        $data=$statment->fetch();
        $count=$statment->rowcount();
        if($count>0){
            $_SESSION['patient_id']=$data['id'];
            $_SESSION['patient_name']=$data['user_name'];
            $_SESSION['patient_full_name']=$data['full_name'];
            header('location:index.php');
            exit();
        }
    }
?>
<head>
    <title>LOGIN</title>
    <meta charset="utf-8">
    <link rel="stylesheet"href="css/login_patient.css">
</head>
<body>
    <form action="<?php $_SERVER['PHP_SELF']; ?>" method="POST">
        <legend>Patient Login</legend>
        <label></label> 
        <input type ="text" name="patient_user_name" placeholder="name...." required><br> 
        <label></label>
        <input  type ="password" name="password" placeholder="password...." required><br>
        <input id="loa" type="submit" value="Log in" name="login"><br>
    </form>
</body>