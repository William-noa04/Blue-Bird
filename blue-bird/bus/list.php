<?php
require_once __DIR__ . '/../config/db.php';   // $pdo
include __DIR__ . '/../templates/header.php';

// Message (si redirection avec query string)
$flash = '';
if (!empty($_GET['success'])) {
    $flash = '<p class="success">' . htmlspecialchars($_GET['success']) . '</p>';
}
if (!empty($_GET['error'])) {
    $flash = '<p class="error">' . htmlspecialchars($_GET['error']) . '</p>';
}

// Récupérer tous les bus
$stmt = $pdo->query("SELECT id_bus, immatriculation, marque, capacite FROM bus ORDER BY id_bus DESC");
$buses = $stmt->fetchAll();
?>

<h2>Liste des Bus</h2>

<?php echo $flash; ?>

<p><a class="btn btn-green" href="add.php">+ Ajouter un bus</a></p>

<table>
  <thead>
    <tr>
      <th>ID</th>
      <th>Immatriculation</th>
      <th>Marque</th>
      <th>Capacité</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php if (empty($buses)): ?>
      <tr><td colspan="5">Aucun bus trouvé.</td></tr>
    <?php else: ?>
      <?php foreach ($buses as $bus): ?>
        <tr>
          <td><?php echo htmlspecialchars($bus['id_bus']); ?></td>
          <td><?php echo htmlspecialchars($bus['immatriculation']); ?></td>
          <td><?php echo htmlspecialchars($bus['marque']); ?></td>
          <td><?php echo htmlspecialchars($bus['capacite']); ?></td>
          <td>
            <a class="btn btn-blue" href="edit.php?id=<?php echo $bus['id_bus']; ?>">Modifier</a>
            <a class="btn btn-red" href="delete.php?id=<?php echo $bus['id_bus']; ?>" onclick="return confirm('Supprimer ce bus ?');">Supprimer</a>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php endif; ?>
  </tbody>
</table>

<?php include __DIR__ . '/../templates/footer.php'; ?>
