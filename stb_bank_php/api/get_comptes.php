<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("SELECT id, numero_compte, type_compte, solde, statut FROM comptes WHERE client_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$comptes = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($comptes);
?>