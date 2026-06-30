<?php
session_start();
require 'db.php';

$email = $_POST['email'];
$password = $_POST['password'];

$stmt = $pdo->prepare("SELECT * FROM clients WHERE email = ?");
$stmt->execute([$email]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['password'])) {
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['username'] = $user['nom'];
    $_SESSION['prenom'] = $user['prenom'];
    header("Location: ../pages/dashboard.html");
    exit;
} else {
    header("Location: ../pages/login.html?error=1");
    exit;
}
?>