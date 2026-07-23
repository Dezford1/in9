<?php
// db.php — Include this file at the top of every CRUD script
$host = "localhost";
$user = "dforddowling1";   // Your GSU username
$pass = "dforddowling1";   // Your MySQL password
$db   = "dforddowling1";            // DB name for this class

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("DB Error: " . $conn->connect_error);
}
// $conn is now available in any file that requires this