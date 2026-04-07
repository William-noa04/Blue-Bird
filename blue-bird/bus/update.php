<?php
require_once __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php?error=Invalid+request');
    exit;
}

$id_bus = isset($_POST['id_bus']) ? trim($_POST['id_bus']) : '';
$immatriculation = isset($_POST['immatriculation']) ? trim($_POST['immatriculation']) : '';
$marque = isset($_POST['marque']) ? trim($_POST['marque']) : '';
$capacite = isset($_POST['capacite']) ? trim($_POST['capacite']) : '';

$errors = [];

if ($id_bus === '' || !ctype_digit($id_bus)) {
    $errors[] = "ID invalide.";
}

if ($immatriculation === '') {
    $errors[] = "L'immatriculation est requise.";
} elseif (strlen($immatriculation) > 20) {
    $errors[] = "Immatriculation trop longue (max 20).";
} elseif (!preg_match('/^[A-Za-z0-9\-\s]+$/u', $immatriculation)) {
    $errors[] = "Immatriculation contient des caractères invalides.";
}

if ($marque === '') {
    $errors[] = "La marque est requise.";
} elseif (strlen($marque) > 50) {
    $errors[] = "La marque est trop longue (max 50).";
}

if ($capacite === '' || !ctype_digit($capacite) || (int)$capacite <= 0) {
    $errors[] = "La capacité doit être un entier positif.";
}

if (!empty($errors)) {
    $err = urlencode(implode(' | ', $errors));
    header("Location: edit.php?id={$id_bus}&error={$err}");
    exit;
}

// Mettre à jour
try {
    $stmt = $pdo->prepare("UPDATE bus SET immatriculation = :immatriculation, marque = :marque, capacite = :capacite WHERE id_bus = :id_bus");
    $stmt->execute([
        ':immatriculation' => $immatriculation,
        ':marque' => $marque,
        ':capacite' => (int)$capacite,
        ':id_bus' => (int)$id_bus
    ]);
    header("Location: list.php?success=" . urlencode("Bus modifié avec succès"));
    exit;
} catch (PDOException $e) {
    header("Location: edit.php?id={$id_bus}&error=" . urlencode("Erreur lors de la mise à jour: " . $e->getMessage()));
    exit;
}
