<?php
require '../config/db.php';

if (!isset($_GET['id'])) {
    header("Location: voyage_list.php?error=missing_id");
    exit;
}

$id = intval($_GET['id']);

// Vérifier si des billets utilisent ce voyage
$check = $pdo->prepare("SELECT COUNT(*) FROM billets WHERE id_voyage_retour = ?");
$check->execute([$id]);
$billetsCount = $check->fetchColumn();

if ($billetsCount > 0) {
    // On empêche la suppression
    header("Location: voyage_list.php?error=linked_billets");
    exit;
}

// Suppression autorisée
$stmt = $pdo->prepare("DELETE FROM voyages WHERE id_voyage = ?");
$stmt->execute([$id]);

header("Location: voyage_list.php?success=deleted");
exit;
?>
