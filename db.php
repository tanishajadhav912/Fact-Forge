
<?php
$host = "127.0.0.1";
$user = "root";
$pass = "";
$dbname = "quiz_portal";

$conn = new mysqli($host, $user, $pass, $dbname, 3307);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$portal_name = "FactForge";
?>
