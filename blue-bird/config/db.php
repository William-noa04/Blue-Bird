<?php
$host = 'localhost';
$dbname = 'blue_blird';
$username = 'root';
$password = 'jude2007';
$port = 3309;

$options = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES => false,
];

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        $options
    );
    // echo "✅ Connexion réussie avec PDO !<br>"; // Commentez après vérification
} catch (PDOException $e) {
    die("❌ Erreur de connexion : " . $e->getMessage());
}
?>