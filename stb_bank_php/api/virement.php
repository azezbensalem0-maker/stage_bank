<?php
session_start();
require 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non authentifié.']);
    exit;
}

$compte_source_id   = intval($_POST['compte_source_id'] ?? 0);
$numero_destination = trim($_POST['numero_destination'] ?? '');
$montant            = floatval($_POST['montant'] ?? 0);
$description        = trim($_POST['description'] ?? 'Virement');

if ($compte_source_id <= 0 || empty($numero_destination) || $montant <= 0) {
    echo json_encode(['success' => false, 'message' => 'Données invalides.']);
    exit;
}

// Verify source account belongs to logged-in client
$stmt = $pdo->prepare("SELECT * FROM comptes WHERE id = ? AND client_id = ?");
$stmt->execute([$compte_source_id, $_SESSION['user_id']]);
$source = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$source) {
    echo json_encode(['success' => false, 'message' => 'Compte source introuvable.']);
    exit;
}

if (floatval($source['solde']) < $montant) {
    echo json_encode(['success' => false, 'message' => 'Solde insuffisant.']);
    exit;
}

// Find destination account by numero_compte
$stmt = $pdo->prepare("SELECT * FROM comptes WHERE numero_compte = ?");
$stmt->execute([$numero_destination]);
$destination = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$destination) {
    echo json_encode(['success' => false, 'message' => 'Compte destination introuvable. Vérifiez le numéro.']);
    exit;
}

if ($destination['id'] === $source['id']) {
    echo json_encode(['success' => false, 'message' => 'Vous ne pouvez pas virer vers le même compte.']);
    exit;
}

// Execute transfer
$stmt = $pdo->prepare("UPDATE comptes SET solde = solde - ? WHERE id = ?");
$stmt->execute([$montant, $source['id']]);

$stmt = $pdo->prepare("UPDATE comptes SET solde = solde + ? WHERE id = ?");
$stmt->execute([$montant, $destination['id']]);

// Record transaction
$stmt = $pdo->prepare(
    "INSERT INTO transactions (compte_source, compte_destination, montant, type_transaction, description)
     VALUES (?, ?, ?, 'virement', ?)"
);
$stmt->execute([$source['id'], $destination['id'], $montant, $description]);

echo json_encode(['success' => true]);
?>
