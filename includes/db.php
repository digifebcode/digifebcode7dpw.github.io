<?php
$host = 'localhost';
$user = 'root';
$pass = 'root'; // Password default MAMP adalah 'root'
$dbname = 'digifeb_db';
$port = 8889; // Port default MySQL MAMP adalah 8889

$conn = new mysqli($host, $user, $pass, $dbname, $port);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
