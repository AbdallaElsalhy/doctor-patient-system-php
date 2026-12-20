<?php
    include'connect.php';
    session_start();
    $patient_id=$_SESSION['patient_id'];
    if(isset($patient_id)){
        $statment=$db->prepare("SELECT * FROM patient WHERE id=? LIMIT 1");
        $statment->execute(array($patient_id));
        $data=$statment->fetch();
        ?>
        <html>
            <head>
                <link rel="stylesheet" href="css/user_profile.css">
            </head>
            <body>
                <h2 style="text-align:center">User Profile</h2>
                <div class="card">
                  <h1><?php echo $data['full_name']; ?></h1>
                  <p class="title"><?php echo $data['user_name']; ?></p>
                  <p class="title"><?php echo $data['phone']; ?></p>
                  <p class="title"><?php echo $data['gender']; ?></p>
                  <p class="title"><?php echo $data['email']; ?></p>
                  <p><button><a href="edit.php" style="text-decoration:none; color:gray; " >Edit</a></button></p>
                </div>
            </body>
        </html>
<?php  exit();  }else { ?>
                    <script>alert('please log in again.... <?php header('refresh:1;url=log_in_patient.php'); ?> '); </script>
<?php exit(); }
?>
