<?php
    include 'connect.php';
    session_start();
     if($_GET['do']==0){   
        if(isset($_SESSION['doctor_id']) && $_GET['status']==0){
            $post_id=$_GET['post_id'];
            $stmt=$db->prepare("UPDATE patient_post SET status=1 WHERE id=?");//
            $stmt->execute(array($post_id));?>
            <script>alert('success to activate this post... <?php header('refresh:0;url=dashboard(post).php'); ?>');</script>
        <?php exit();}else{?>
            <script>alert('something got wrong... <?php header('refresh:0;url=dashboard(post).php'); ?>');</script>
       <?php exit();}
    }else{?>
        <script>alert('this post already activated..<?php header('refresh:0;url=dashboard(post).php'); ?>');</script>
     <?php exit();}
?>