<?php
// 2572015 - Steven Theodore Alden
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "db_webdasar";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

$mysqli = new mysqli($servername, $username, $password, $dbname);
if ($mysqli->connect_errno) {
    die("Koneksi mysqli gagal: " . $mysqli->connect_error);
}
?>
