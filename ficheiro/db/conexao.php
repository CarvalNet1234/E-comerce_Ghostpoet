<?php
$host = 'localhost';
$dbname = 'u548182303_Ghost_pt';
$username = 'u548182303_Ghost';
$password = 'Ghost2002.';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo 'Connection failed: ' . $e->getMessage();
}
?>

