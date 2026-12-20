<?php
// Copy this file to connect.php and fill in your local database settings.
$dsn = 'mysql:host=localhost;dbname=YOUR_DATABASE_NAME';
$user = 'root';
$pass = '';
$options = array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION);
try {
    $con = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
}
