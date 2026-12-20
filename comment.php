
<?php
    include'connect.php';
	session_start();
    if($_SERVER['REQUEST_METHOD']=='POST' && isset($_SESSION['patient_id']) && isset($_SESSION['patient_name'])){
            $doctor_comment=$_POST['comment'];
            $post_id=$_POST['post_id'];
            $comment_date=date('y-m-d h:i:s');
            $comment_stat=$db->prepare("INSERT INTO post_comment (comment,post_id,date) VALUES (:zcomment,:zpost_id,:zdate)");
            $comment_stat->execute(array('zcomment'=>$doctor_comment,'zpost_id'=>$post_id,'zdate'=>$comment_date));
            $c_count=$comment_stat->rowcount();
            if($c_count>0){
                header("refresh:1;url=index.php");
                exit();
            }
        }
?>