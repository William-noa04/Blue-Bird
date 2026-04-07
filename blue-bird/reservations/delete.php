<?php
require_once '../config/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    header('Location: list.php');
    exit;
}

try {
    $sql = "DELETE FROM reservations WHERE id_reservation = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    
    header('Location: list.php?deleted=1');
} catch (PDOException $e) {
    die("Erreur lors de la suppression : " . $e->getMessage());
}
?>