<?php
session_start();
require 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non authentifié.']);
    exit;
}

$type        = $_POST['type_transaction'] ?? '';
$montant     = floatval($_POST['montant'] ?? 0);
$compte_id   = intval($_POST['compte_id'] ?? 0);
$description = trim($_POST['description'] ?? '');

if (!in_array($type, ['depot', 'retrait']) || $montant <= 0 || $compte_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Données invalides.']);
    exit;
}

// Verify account belongs to logged-in client
$stmt = $pdo->prepare("SELECT * FROM comptes WHERE id = ? AND client_id = ?");
$stmt->execute([$compte_id, $_SESSION['user_id']]);
$compte = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$compte) {
    echo json_encode(['success' => false, 'message' => 'Compte introuvable.']);
    exit;
}

if ($type === 'retrait' && floatval($compte['solde']) < $montant) {
    echo json_encode(['success' => false, 'message' => 'Solde insuffisant.']);
    exit;
}

// Update balance
if ($type === 'depot') {
    $nouveau_solde = floatval($compte['solde']) + $montant;
} else {
    $nouveau_solde = floatval($compte['solde']) - $montant;
}

$stmt = $pdo->prepare("UPDATE comptes SET solde = ? WHERE id = ?");
$stmt->execute([$nouveau_solde, $compte_id]);

// Record transaction
$stmt = $pdo->prepare(
    "INSERT INTO transactions (compte_source, compte_destination, montant, type_transaction, description)
     VALUES (?, ?, ?, ?, ?)"
);
$stmt->execute([$compte_id, $compte_id, $montant, $type, $description]);

echo json_encode(['success' => true]);
?>
