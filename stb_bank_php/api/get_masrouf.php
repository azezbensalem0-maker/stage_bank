<?php
session_start();
require 'db.php';
 
header('Content-Type: application/json');
 
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'non_authentifie']);
    exit;
}
 
$compte_id = intval($_GET['compte_id'] ?? 0);
 
// Verify the account belongs to this client
$stmt = $pdo->prepare("SELECT id FROM comptes WHERE id = ? AND client_id = ?");
$stmt->execute([$compte_id, $_SESSION['user_id']]);
if (!$stmt->fetch()) {
    echo json_encode(['error' => 'compte_invalide']);
    exit;
}
 
$stmt = $pdo->prepare("SELECT * FROM masrouf WHERE compte_id = ? ORDER BY date_ajout DESC");
$stmt->execute([$compte_id]);
$entries = $stmt->fetchAll(PDO::FETCH_ASSOC);
 
$total = 0;
foreach ($entries as $e) {
    $total += ($e['type_op'] === 'plus') ? floatval($e['montant']) : -floatval($e['montant']);
}
 
echo json_encode([
    'entries' => $entries,
    'total'   => $total
]);
?>
 