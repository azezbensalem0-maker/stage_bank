<?php
session_start();
require 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'non_authentifie']);
    exit;
}

$client_id = $_SESSION['user_id'];

// Get client info
$stmt = $pdo->prepare("SELECT id, nom, prenom, email, date_creation FROM clients WHERE id = ?");
$stmt->execute([$client_id]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);

// Get accounts
$stmt = $pdo->prepare("SELECT * FROM comptes WHERE client_id = ? ORDER BY date_ouverture ASC");
$stmt->execute([$client_id]);
$comptes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get recent transactions
$transactions = [];
$compte_ids = array_column($comptes, 'id');
if (!empty($compte_ids)) {
    $placeholders = implode(',', array_fill(0, count($compte_ids), '?'));
    $stmt = $pdo->prepare(
        "SELECT * FROM transactions
         WHERE compte_source IN ($placeholders) OR compte_destination IN ($placeholders)
         ORDER BY date_transaction DESC LIMIT 10"
    );
    $stmt->execute(array_merge($compte_ids, $compte_ids));
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

echo json_encode([
    'client'       => $client,
    'comptes'      => $comptes,
    'transactions' => $transactions
]);
?>
