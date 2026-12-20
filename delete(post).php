<?php
    include 'connect.php';
    session_start();
    if(isset($_SESSION['doctor_id'])){
        $post_id=$_GET['post_id'];
        $stmt=$db->prepare("DELETE FROM patient_post WHERE id=? ");
        $stmt->execute(array($post_id));
        $count=$stmt->rowcount();
        if($count>0){
            header('location:dashboard(post).php');
        }
        exit();
    }else{?>
        <script>alert('please log in again <?php header("refresh:3;url=log_in_doctor.php"); ?>');</script>
    <?php exit(); }    
?>