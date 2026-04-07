<?php
require_once __DIR__ . '/../config/db.php';

if (empty($_GET['id']) || !ctype_digit($_GET['id'])) {
    header('Location: list.php?error=' . urlencode('ID invalide'));
    exit;
}
$id = (int)$_GET['id'];

try {
    // Optionnel : vérifier si le bus est référencé dans la table voyages
    $check = $pdo->prepare("SELECT COUNT(*) as cnt FROM voyages WHERE id_bus = :id");
    $check->execute([':id' => $id]);
    $row = $check->fetch();
    if ($row && $row['cnt'] > 0) {
        header('Location: list.php?error=' . urlencode('Impossible de supprimer : bus utilisé par un voyage'));
        exit;
    }

    $stmt = $pdo->prepare("DELETE FROM bus WHERE id_bus = :id");
    $stmt->execute([':id' => $id]);

    header('Location: list.php?success=' . urlencode('Bus supprimé avec succès'));
    exit;
} catch (PDOException $e) {
    header('Location: list.php?error=' . urlencode('Erreur lors de la suppression: ' . $e->getMessage()));
    exit;
}
