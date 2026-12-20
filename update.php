<?php
    include 'connect.php';
    session_start();
    $patient_id=$_SESSION['patient_id'];
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $patient_full_name=$_POST['patient_full_name'];
        $patient_name=$_POST['patient_name'];
        $patient_phone=$_POST['patient_phone'];
        $patient_age=$_POST['patient_age'];
        $patient_gender=$_POST['patient_gender'];
        $patient_email=$_POST['patient_email'];
        $patient_new_password=$_POST['new_password'];
        $patient_old_password=$_POST['old_password'];
        if($patient_new_password == ''){
            $hashed_password=$patient_old_password;
            }else{
            $hashed_password=sha1($patient_new_password);
            }
        $form_statment=$db->prepare("UPDATE patient SET user_name=? ,password=? ,full_name=? ,phone=? ,age=? ,gender=? ,email=? WHERE id=? ");
        $form_statment->execute(array($patient_name,$hashed_password,$patient_full_name,$patient_phone,$patient_age,$patient_gender,$patient_email,$patient_id));
        ?>
            <script>alert('Success <?php if($_SESSION['come_from'] == 1){header("refresh:0;url=dashboard.php");}elseif($_SESSION['come_from'] == 0){header("refresh:0;url=user_profile.php");} ?>');</script>
        <?php exit();
    }
?>