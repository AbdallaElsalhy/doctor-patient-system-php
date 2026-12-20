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
                <title>Edit</title>
                <meta charset="utf-8">
                <link rel="stylesheet"href="css/edit.css">
            </head>
            <body>
                <form action="update.php" method="POST">
                    <legend>Editing Data</legend>
                    <label></label>
                    <input type="text" name="patient_full_name" value="<?php echo $data['full_name'] ; ?>" required><br>
                    <label></label>
                    <input type="text" name="patient_name" value="<?php echo $data['user_name']; ?>" required><br>
                    <label></label>
                    <input type="email" name="patient_email" value="<?php echo $data['email'] ; ?>" required><br>
                    <label></label>
                    <input type="text" name="patient_phone" value="<?php echo $data['phone']; ?>" required><br>
                    <label></label>
                    <input id="ag" type="number" name="patient_age" value="<?php echo $data['age']; ?>" minlength="12" maxlength="100" required><br>
                    <input type="hidden" name="old_password" value="<?php echo $data['password']; ?>" minlength="2" required>
                    <label></label>
                    <input type="password" name="new_password" placeholder="New Password ...."><br>
                    <label></label>
                    <input type="radio" name="patient_gender" value="male" <?php if($data['gender'] == 'male'){echo 'checked';} ?>><span>Male</span>
                    <input id="e1" type="radio" name="patient_gender" value="female" <?php if($data['gender'] == 'female'){echo 'checked';} ?>><span>Female</span><br>
                    <input id="loa" type="submit" value="Edit">
                </form>
            </body>
        </html>    
    <?php } ?>