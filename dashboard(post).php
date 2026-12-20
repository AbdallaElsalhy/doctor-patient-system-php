<?php
    include'connect.php';
    session_start();
    if(isset($_SESSION['doctor_id'])){
        $statment=$db->prepare("SELECT * FROM patient_post ORDER BY `patient_post`.`status` ASC");
        $statment->execute(array());
        $data=$statment->fetchAll();        
        ?>
        <html>
            <head>
                <title>DashBoard</title>
                <meta charset="utf-8">
                <link rel="stylesheet"href="css/dashboard1.css">
                <link rel="stylesheet" href="css/bootstrap.css">
                <script src="js/html5shiv.min.js"></script>
                <script src="js/respond.min.js"></script>
                <script src="js/nav.js"></script>
        
            </head>
              <body>
                  <h1>DashBoard (Post Management)</h1>
                  <table id="t01">
                      <tr>
                          <td>Full Name</td>
                          <td>Post</td>
                          <td>Date</td>
                          <td>Delete Post</td>
                          <td>Active Post</td>
                      </tr>
                  <?php foreach($data as $data){?>
                      <tr>
                          <td><?php echo $data['patient_full_name']; ?></td>
                          <td><?php echo $data['patient_post']; ?></td>
                          <td><?php echo $data['date'];?></td> 
                          <td id="del"><a href="delete(post).php?post_id=<?php echo $data['id']; ?>" class='btn btn-danger confirm'>delete</a></td>
                    <?php if($data['status']==0){?>
                        <td><a href="active.php?post_id=<?php echo $data['id'] .'&status='.$data['status'] ;?>&do=0" type="button" class="btn btn-success" >active</a></td>
                     <?php }if($data['status']==1){ ?>
                           <td><a href="active.php?post_id=<?php echo $data['id'] .'&status='.$data['status'] ;?>&do=1" type="button" class="btn btn-success" >activated</td>
                       <?php } ?>
                      </tr>
                     <?php } ?>
                  </table>
              </body>
          </html>
    <?php }else{ ?>
            <script>alert('please log in... <?php header("refresh:1;url=log_in_doctor.php"); ?>'); </script>
        <?php exit(); } 
?>
    <script src="js/jquery-1.12.1.min.js"></script>
    <script src="js/file.js"></script>
    <script src="js/typed.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script>
        $('.confirm').click(function() {
            return confirm('Are Your Sure ?');
        });
    </script>