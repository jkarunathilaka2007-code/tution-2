<?php
$servername = "sql100.infinityfree.com";
$dbusername = "if0_40275469";
$dbpassword = "33617953Janith"; // XAMPP default
$dbname = "if0_40275469_techhub_db";

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<?php
$DB_HOST = 'sql100.infinityfree.com';
$DB_NAME = 'if0_40275469_techhub_db';
$DB_USER = 'if0_40275469';
$DB_PASS = '33617953Janith'; // XAMPP default empty

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) die("DB Connection failed: ".$mysqli->connect_error);
$mysqli->set_charset("utf8mb4");
?>

<?php
$host = "sql100.infinityfree.com";
$user = "if0_40275469"; // default XAMPP user
$pass = "33617953Janith";
$dbname = "if0_40275469_techhub_db"; // oyage database name eka danna

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<?php
$host = "sql100.infinityfree.com";
$user = "if0_40275469";
$pass = "33617953Janith";
$dbname = "if0_40275469_techhub_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<?php
$host = 'sql100.infinityfree.com';
$user = 'if0_40275469';
$pass = '33617953Janith';
$dbname = 'if0_40275469_techhub_db'; // <-- database name eka mekata danna

$conn = new mysqli($host, $user, $pass, $dbname);

if($conn->connect_error){
  die("Database connection failed: " . $conn->connect_error);
}
?>