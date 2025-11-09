<?php
// Database config - change before use
$host = 'localhost';
$db = 'maas_school_db';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed: " . $e->getMessage());
}

define('BASE_URL', 'http://localhost/maasweb25/'); // 
session_start();
?>