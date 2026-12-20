<?php
    include 'connect.php';
    session_start();
    echo 'rnf';
    if(isset($_SESSION['doctor_id'])){
        $patient_id=$_GET['patient_id'];
        $stmt=$db->prepare("DELETE FROM patient WHERE id=? ");
        $stmt->execute(array($patient_id));
        $count=$stmt->rowcount();
        if($count>0){
            header('location:dashboard.php');
        }
        exit();
    }else{?>
        <script>alert('please log in again <?php header("refresh:3;url=log_in_doctor.php"); ?>');</script>
    <?php exit(); }    
?>