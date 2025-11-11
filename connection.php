<?php
require_once('constant.php');

$servername = DB_SERVER;
$username   = DB_USER;
$password   = DB_PASSWORD;
$dbname     = DB_NAME;

// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>
