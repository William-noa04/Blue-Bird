<?php
session_start();
require_once '../auth/check_auth.php';
requireAdmin();

require_once '../config/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: list.php');
    exit;
}

try {
    $sql = "DELETE FROM employes WHERE id_employe = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    
    header('Location: list.php?deleted=1');
    exit;
} catch (PDOException $e) {
    die("Erreur lors de la suppression : " . $e->getMessage());
}
?>