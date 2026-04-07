<?php
require_once '../config/db.php';

// Récupération des voyages avec l'immatriculation du bus
$sql = "SELECT voyages.*, bus.immatriculation AS bus_numero 
        FROM voyages 
        JOIN bus ON voyages.id_bus = bus.id_bus
        ORDER BY voyages.id_voyage DESC";  // Changez selon le vrai nom de la colonne ID
$stmt = $pdo->query($sql);
$voyages = $stmt->fetchAll();
?>

<?php include '../templates/header.php'; ?>

<h2>Liste des voyages</h2>
<a href="voyage_add.php" class="btn">Ajouter un voyage</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Départ</th>
            <th>Destination</th>
            <th>Date départ</th>
            <th>Prix</th>
            <th>Bus</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($voyages as $v): ?>
        <tr>
            <td><?= htmlspecialchars($v['id_voyage'] ?? '') ?></td> <!-- Changez selon le vrai nom -->
            <td><?= htmlspecialchars($v['depart'] ?? '') ?></td>
            <td><?= htmlspecialchars($v['destination'] ?? '') ?></td>
            <td><?= htmlspecialchars($v['date_depart'] ?? '') ?></td>
            <td><?= htmlspecialchars($v['prix'] ?? '') ?> FCFA</td>
            <td><?= htmlspecialchars($v['bus_numero'] ?? '') ?></td>
            <td>
                <a href="voyage_edit.php?id=<?= $v['id_voyage'] ?? '' ?>">Modifier</a> |
                <a href="voyage_delete.php?id=<?= $v['id_voyage'] ?? '' ?>" onclick="return confirm('Supprimer ?')">Supprimer</a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>


<?php include '../templates/footer.php'; ?>
