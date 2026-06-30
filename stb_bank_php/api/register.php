<?php
session_start();
require 'db.php';

$nom = $_POST['nom'];
$prenom = $_POST['prenom'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

// Check if email already exists
$stmt = $pdo->prepare("SELECT id FROM clients WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    header("Location: ../pages/register.html?error=email_exists");
    exit;
}

// Insert new client
$stmt = $pdo->prepare("INSERT INTO clients (nom, prenom, email, password) VALUES (?, ?, ?, ?)");
$stmt->execute([$nom, $prenom, $email, $password]);

$client_id = $pdo->lastInsertId();

// Auto-create a 'courant' account for the new client
$numero = 'STB' . str_pad($client_id, 7, '0', STR_PAD_LEFT);
$stmt = $pdo->prepare("INSERT INTO comptes (client_id, solde, numero_compte, type_compte) VALUES (?, 0.00, ?, 'courant')");
$stmt->execute([$client_id, $numero]);

header("Location: ../pages/login.html?success=1");
exit;
?>