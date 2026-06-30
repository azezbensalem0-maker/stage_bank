<?php
$host = "localhost";
$dbname = "stb_bank";
$username = "root";
$password = "";

$dsn = "mysql:host=" . $host . ";dbname=" . $dbname . ";charset=utf8";

try {
    $pdo = new PDO($dsn, $username, $password);
    $pdo->setAttribute(3, 2);
} catch (Exception $e) {
    die("Erreur : " . $e->getMessage());
}
?>