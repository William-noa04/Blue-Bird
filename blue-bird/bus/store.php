<?php
require_once __DIR__ . '/../config/db.php';

// Vérifier méthode POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: list.php?error=Invalid+request');
    exit;
}

// Récupérer et nettoyer
$immatriculation = isset($_POST['immatriculation']) ? trim($_POST['immatriculation']) : '';
$marque = isset($_POST['marque']) ? trim($_POST['marque']) : '';
$capacite = isset($_POST['capacite']) ? trim($_POST['capacite']) : '';

// Validation serveur
$errors = [];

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
    header("Location: add.php?error={$err}");
    exit;
}

// Inserer en DB (prepared statement)
try {
    $stmt = $pdo->prepare("INSERT INTO bus (immatriculation, marque, capacite) VALUES (:immatriculation, :marque, :capacite)");
    $stmt->execute([
        ':immatriculation' => $immatriculation,
        ':marque' => $marque,
        ':capacite' => (int)$capacite
    ]);

    header("Location: list.php?success=" . urlencode("Bus ajouté avec succès"));
    exit;
} catch (PDOException $e) {
    // Loger l'erreur en dev, message générique en prod
    header("Location: add.php?error=" . urlencode("Erreur lors de l'insertion: " . $e->getMessage()));
    exit;
}
