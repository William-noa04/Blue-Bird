<?php
require_once __DIR__ . '/../config/db.php';
include __DIR__ . '/../templates/header.php';

if (empty($_GET['id']) || !ctype_digit($_GET['id'])) {
    echo '<p class="error">ID invalide.</p>';
    include __DIR__ . '/../templates/footer.php';
    exit;
}
$id = (int)$_GET['id'];

// Récupérer le bus
$stmt = $pdo->prepare("SELECT id_bus, immatriculation, marque, capacite FROM bus WHERE id_bus = :id");
$stmt->execute([':id' => $id]);
$bus = $stmt->fetch();

if (!$bus) {
    echo '<p class="error">Bus introuvable.</p>';
    include __DIR__ . '/../templates/footer.php';
    exit;
}
?>

<h2>Modifier Bus #<?php echo htmlspecialchars($bus['id_bus']); ?></h2>

<form action="update.php" method="post" novalidate>
  <input type="hidden" name="id_bus" value="<?php echo htmlspecialchars($bus['id_bus']); ?>">

  <label for="immatriculation">Immatriculation</label>
  <input type="text" id="immatriculation" name="immatriculation" required maxlength="20" value="<?php echo htmlspecialchars($bus['immatriculation']); ?>">

  <label for="marque">Marque</label>
  <input type="text" id="marque" name="marque" required maxlength="50" value="<?php echo htmlspecialchars($bus['marque']); ?>">

  <label for="capacite">Capacité</label>
  <input type="number" id="capacite" name="capacite" required min="1" max="100" value="<?php echo htmlspecialchars($bus['capacite']); ?>">

  <br><br>
  <button type="submit" class="btn btn-blue">Enregistrer</button>
  <a class="btn" href="list.php">Annuler</a>
</form>

<?php include __DIR__ . '/../templates/footer.php'; ?>
