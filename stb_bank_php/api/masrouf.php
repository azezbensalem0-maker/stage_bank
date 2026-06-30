<?php
session_start();
require 'db.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Non authentifié.']);
    exit;
}

$action = $_POST['action'] ?? '';

function getOwnedCompte($pdo, $compte_id, $client_id) {
    $stmt = $pdo->prepare("SELECT id FROM comptes WHERE id = ? AND client_id = ?");
    $stmt->execute([$compte_id, $client_id]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

if ($action === 'add') {
    $compte_id   = intval($_POST['compte_id'] ?? 0);
    $montant     = floatval($_POST['montant'] ?? 0);
    $type_op     = ($_POST['type_op'] ?? 'minus') === 'plus' ? 'plus' : 'minus';
    $description = trim($_POST['description'] ?? '');

    if ($compte_id <= 0 || $montant <= 0) {
        echo json_encode(['success' => false, 'message' => 'Données invalides.']);
        exit;
    }

    if (!getOwnedCompte($pdo, $compte_id, $_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Compte introuvable.']);
        exit;
    }

    $stmt = $pdo->prepare(
        "INSERT INTO masrouf (compte_id, montant, type_op, description) VALUES (?, ?, ?, ?)"
    );
    $stmt->execute([$compte_id, $montant, $type_op, $description]);

    echo json_encode(['success' => true, 'id' => $pdo->lastInsertId()]);
    exit;
}

if ($action === 'delete') {
    $id        = intval($_POST['id'] ?? 0);
    $compte_id = intval($_POST['compte_id'] ?? 0);

    if (!getOwnedCompte($pdo, $compte_id, $_SESSION['user_id'])) {
        echo json_encode(['success' => false, 'message' => 'Compte introuvable.']);
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM masrouf WHERE id = ? AND compte_id = ?");
    $stmt->execute([$id, $compte_id]);

    echo json_encode(['success' => true]);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Action inconnue.']);
?>