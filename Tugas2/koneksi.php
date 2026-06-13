<?php
// 2572015 - Steven Theodore Alden
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "latihan_login";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
?>
