<?php
    include'connect.php';
    session_start();
    if(isset($_SESSION['doctor_id'])){
        $statment=$db->prepare("SELECT * FROM patient");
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
                  <h1>DashBoard (User Management)</h1>
                  <table id="t01">
                      <tr>
                          <td>Name</td>
                          <td>Phone</td>
                          <td>Age</td>
                          <td>Gender</td>
                          <td colspan="3">Delete User</td>
                      </tr>
                  <?php foreach($data as $data){?>
                      <tr>
                          <td><?php echo $data['full_name']; ?></td>
                          <td><?php echo $data['phone']; ?></td>
                          <td><?php echo $data['age'] ."  year" ;?></td>
                          <td><?php echo $data['gender']; ?></td> 
                          <td id="del"><a href="delete.php?patient_id=<?php echo $data['id']; ?>" class='btn btn-danger confirm'>delete</a></td>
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