<?php
	include'connect.php';
	session_start();
	$post_statm=$db->prepare("SELECT * FROM patient_post WHERE status=1 ORDER BY `patient_post`.`date` DESC ");
	$post_statm->execute(array());
	$post_data=$post_statm->fetchAll();
	
	if($_SERVER['REQUEST_METHOD']=='POST' && isset($_SESSION['patient_id']) && isset($_SESSION['patient_name']) && $_GET['do']=='post'){
		$patient_post=$_POST['post_massage'];
		$patient_full_name=$_SESSION['patient_full_name'];
		$patient_post_date=date('y-m-d h:i:s');
		$statement=$db->prepare("INSERT INTO patient_post (patient_post,patient_full_name,date) VALUES (:zpatient_post,:zpatient_full_name,:zdate)");
		$statement->execute(array( 'zpatient_post'=>$patient_post,'zpatient_full_name'=>$patient_full_name,'zdate'=>$patient_post_date));
		$count=$statement->rowcount();
		if($count>0){?>
			<script>alert('your post waiting doctor agreement...<?php header("refresh:0;url=index.php"); ?>');</script>
		<?php	exit();
		}
	}
	if($_SERVER['REQUEST_METHOD']=='POST' && isset($_SESSION['doctor_id']) && isset($_SESSION['doctor_name']) && $_GET['do']=='comment' ){
            $doctor_comment=$_POST['comment'];
            $post_id=$_POST['post_id'];
            $comment_date=date('y-m-d h:i:s');
            $comment_stat=$db->prepare("INSERT INTO post_comment (comment,post_id,date) VALUES (:zcomment,:zpost_id,:zdate)");
            $comment_stat->execute(array('zcomment'=>$doctor_comment,'zpost_id'=>$post_id,'zdate'=>$comment_date));
            $c_count=$comment_stat->rowcount();
            if($c_count>0){
                header("location:index.php");
                exit();
            }
        }
?>
<html>
	<head>
		<link rel="stylesheet"href="css/time_line.css">
		<link rel="stylesheet"href="css/index1.css">
        <link rel="stylesheet" href="css/bootstrap.css">
        <script src="js/html5shiv.min.js"></script>
		<script src="js/respond.min.js"></script>
        <script src="js/nav.js"></script>
	</head>
	<body>
        <div style=" background-color:hsla(225, 100%, 50%, 0.6);border-radius:5px;margin:5px; " class="sticky">
            <div class="logo">
                <label id="l1"></label> <label id="l2">BUSNIESS</label>
            </div>
            <div  class="home">
                <a href="index.php">Home</a>
                <a href="#">Popular Question</a>
                <a href="#" >Weekly Magazine</a>
            </div>
			<?php  if(isset($_SESSION['patient_name']) && isset($_SESSION['patient_id'])){?>
                <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style=" margin-top:8px;left:-30px;padding-left:20px;padding-right:20px; ">
                         <?PHP echo $_SESSION['patient_full_name']; ?>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                          <a class="dropdown-item" href="user_profile.php" target="_blank" style="display:block;margin:10px;">Profile</a>
                          <a class="dropdown-item" href="edit.php" target="_blank" style=" margin:10px;display:block;">Edit Information</a>
						   <a class="dropdown-item" href="log_out.php" style=" margin:10px;">Log Out</a>
                        </div>
                </div> <?php }elseif(isset($_SESSION['doctor_name']) && isset($_SESSION['doctor_id'])){?>
                <div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style=" margin-top:8px;margin-right:10px; ">
                         <?PHP echo 'DR/ ' . $_SESSION['doctor_name']; ?>
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                          <a class="dropdown-item" href="dashboard.php" target="_blank" style="display:block;margin:10px;">Manage Patient Accounts</a>
                          <a class="dropdown-item" href="dashboard(post).php" target="_blank" style=" margin:10px;display:block;">Manage Patient Posts</a>
                          <a class="dropdown-item" href="log_out.php" style=" margin:10px;">Log Out</a>
						</div>
                </div>  <?php }else{ ?>
							<div class="dropdown">
                        <button class="btn btn-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" style=" margin-top:8px;margin-right:10px; ">
                         Log In
                        </button>
                        <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                          <a class="dropdown-item" href="log_in_patient.php" target="_blank" style="display:block;margin:10px;">Patient</a>
                          <a class="dropdown-item" href="log_in_doctor.php" target="_blank" style=" margin:10px;display:block;">Doctor</a>
						  <a class="dropdown-item" href="regestration.php" target="_blank" style=" margin:10px;">Sign Up</a>
						</div>
                </div>	
				<?php } ?>
			</div>
			<br>
			<div class="all">
        <div class="w_post">
                   <form action="<?php $_SERVER['PHP_SELF']; ?>?do=post" method="POST">
                       <input type="submit" value="POST" <?php if(isset($_SESSION['doctor_id']) || isset($_SESSION['doctor_name']) || !isset($_SESSION['patient_id'])|| !isset($_SESSION['patient_name']) ){echo 'disabled';} ?> >
                       <textarea id="tx"  name="post_massage" required placeholder="Write Your Massage...." maxlength="499" <?php if(isset($_SESSION['doctor_id']) || isset($_SESSION['doctor_name']) || !isset($_SESSION['patient_id'])|| !isset($_SESSION['patient_name']) ){echo 'disabled';} ?> ></textarea>
                   </form>
               </div>
	<?php foreach($post_data as $post_data){ ?>
           <br><br><br><br><br><br><br><br><br><br>
           <hr>
        <div class="timeline">
               <p><?php echo $post_data['patient_full_name']; ?></p>
               <p><?php echo $post_data['date']; ?></p>
               <div class="c_post">
                   <div id="time_lien"><?php echo $post_data['patient_post']; ?></div>
                </div>
               <div class="comment">
				<?php
					$post_id_for_select=$post_data['id'];
					$comment_show_stat=$db->prepare("SELECT * FROM post_comment WHERE post_id=?");
					$comment_show_stat->execute(array($post_id_for_select));
					$comment_show_data=$comment_show_stat->fetchAll();
				?>
				   <ul>
					<?php foreach($comment_show_data as $comment_show_data){ ?>
                       <li><?php echo $comment_show_data['comment']; ?></li>
                       <?php }?>
                   </ul>
				   <?php if(isset($_SESSION['doctor_name']) && isset($_SESSION['doctor_id'])){ ?>
                   <form class="post_comment" action="<?php $_SERVER['PHP_SELF']; ?>?do=comment" method="POST">
                       <input id="tx3" type="text" name="comment" placeholder="write your comment....">
					   <input type="hidden" name="post_id" value="<?php echo $post_data['id']; ?>">
                       <input id="sub" style=" font-family: fontawesome; " type="submit" value="">
                   </form>
				   <?php }else{
					echo '<div class="alert alert-danger" role="alert" style=" width:500px; "> the comment is available for doctors ... </div>' ;
					} ?>
               </div>			   
            </div>
		<?php }?>
        </div>
    </div>
	     <script src="js/jquery-1.12.1.min.js"></script>
         <script src="js/file.js"></script>
         <script src="js/typed.js"></script>
         <script src="js/bootstrap.min.js"></script>        
	</body>
</html>