<?php
/**
 * Fichier de protection des pages
 * À inclure en haut de chaque page qui nécessite une authentification
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

// Vérifier si l'utilisateur est admin
function isAdmin() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

// Vérifier si l'utilisateur est client
function isClient() {
    return isset($_SESSION['user_role']) && $_SESSION['user_role'] === 'client';
}

// Rediriger vers la page de connexion si non connecté
function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: /blue-blird/auth/login.php');
        exit;
    }
}

// Requérir les droits admin
function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: /blue-blird/client/dashboard.php');
        exit;
    }
}

// Requérir les droits client
function requireClient() {
    requireLogin();
    if (!isClient()) {
        header('Location: /blue-blird/index.php');
        exit;
    }
}

// Obtenir les informations de l'utilisateur connecté
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['user_id'],
        'name' => $_SESSION['user_name'] ?? '',
        'email' => $_SESSION['user_email'] ?? '',
        'role' => $_SESSION['user_role'] ?? ''
    ];
}
?>