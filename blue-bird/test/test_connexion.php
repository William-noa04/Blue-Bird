<?php
$host = 'localhost';
$dbname = 'blue_blird';
$username = 'moi';
$password = 'moi123';

try {
    // On construit le DSN séparément pour debug
    $dsn = "mysql:host=$host;dbname=$dbname";

    echo "<strong>DSN utilisé :</strong> $dsn<br>";
    echo "<strong>Utilisateur :</strong> $username<br>";

    $pdo = new PDO($dsn, $username, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);

    echo "✅ Connexion réussie !<br>";

    // Test simple : lister les tables
    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    echo "<strong>Tables dans la base :</strong><br>";
    if ($tables) {
        echo implode("<br>", $tables);
    } else {
        echo "Aucune table trouvée.";
    }

} catch (PDOException $e) {
    echo "❌ Erreur de connexion à la base de données :<br>";
    echo "<strong>Message :</strong> " . $e->getMessage() . "<br>";
    echo "<strong>Code :</strong> " . $e->getCode() . "<br>";
    echo "<strong>Trace complète :</strong><br><pre>" . $e->getTraceAsString() . "</pre>";
}
