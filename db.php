<?php
$host = "localhost";
$dbname = "np03cs4s250083";
$username = "np03cs4s250083";
$password = "CVi8reEIzJ";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection Failed: " . $e->getMessage());
}
?>