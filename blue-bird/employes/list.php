<?php
session_start();
require_once '../auth/check_auth.php';
requireAdmin();

require_once '../config/db.php';

// Récupération des employés
$sql = "SELECT * FROM employes ORDER BY date_embauche DESC";
$employes = $pdo->query($sql)->fetchAll();

// Statistiques
$stats = [];
$stats['total'] = count($employes);
$stats['actifs'] = count(array_filter($employes, fn($e) => $e['statut'] === 'actif'));
$stats['masse_salariale'] = array_sum(array_column($employes, 'salaire'));
?>

<?php include '../templates/header.php'; ?>

<h2><i class="fas fa-users"></i> Gestion des Employés</h2>

<style>
    .stats-row {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }
    
    .stat-box {
        background: linear-gradient(135deg, #f8f9fa, #fff);
        padding: 20px;
        border-radius: 10px;
        border-left: 4px solid #3498db;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
    }
    
    .stat-box h3 {
        color: #7f8c8d;
        font-size: 0.9em;
        margin: 0 0 10px 0;
    }
    
    .stat-box p {
        font-size: 2em;
        font-weight: bold;
        color: #2c3e50;
        margin: 0;
    }
    
    .employee-photo {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        object-fit: cover;
        background: linear-gradient(135deg, #3498db, #2980b9);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 1.2em;
    }
    
    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 0.85em;
        font-weight: 600;
    }
    
    .status-actif { background: #d4edda; color: #155724; }
    .status-conge { background: #fff3cd; color: #856404; }
    .status-suspendu { background: #f8d7da; color: #721c24; }
</style>

<!-- Statistiques -->
<div class="stats-row">
    <div class="stat-box" style="border-left-color: #3498db;">
        <h3><i class="fas fa-users"></i> Total Employés</h3>
        <p><?= $stats['total'] ?></p>
    </div>
    
    <div class="stat-box" style="border-left-color: #27ae60;">
        <h3><i class="fas fa-user-check"></i> Actifs</h3>
        <p><?= $stats['actifs'] ?></p>
    </div>
    
    <div class="stat-box" style="border-left-color: #f39c12;">
        <h3><i class="fas fa-coins"></i> Masse Salariale</h3>
        <p><?= number_format($stats['masse_salariale'], 0, ',', ' ') ?> F</p>
    </div>
</div>

<a href="add.php" class="btn btn-success" style="margin-bottom: 20px;">
    <i class="fas fa-user-plus"></i> Ajouter un Employé
</a>

<table>
    <thead>
        <tr>
            <th>Photo</th>
            <th>Nom Complet</th>
            <th>Poste</th>
            <th>Téléphone</th>
            <th>Email</th>
            <th>Salaire</th>
            <th>Date d'Embauche</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($employes)): ?>
            <tr>
                <td colspan="9" style="text-align: center; padding: 40px; color: #7f8c8d;">
                    <i class="fas fa-users-slash" style="font-size: 3em; margin-bottom: 15px; display: block;"></i>
                    Aucun employé enregistré
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($employes as $emp): ?>
            <tr>
                <td>
                    <?php if ($emp['photo']): ?>
                        <img src="../uploads/employes/<?= htmlspecialchars($emp['photo']) ?>" 
                             alt="Photo" class="employee-photo">
                    <?php else: ?>
                        <div class="employee-photo">
                            <?= strtoupper(substr($emp['prenom'], 0, 1) . substr($emp['nom'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                </td>
                <td>
                    <strong><?= htmlspecialchars($emp['prenom']) ?> <?= htmlspecialchars($emp['nom']) ?></strong>
                </td>
                <td><?= htmlspecialchars($emp['poste']) ?></td>
                <td>
                    <i class="fas fa-phone" style="color: #3498db;"></i> 
                    <?= htmlspecialchars($emp['telephone']) ?>
                </td>
                <td>
                    <?php if ($emp['email']): ?>
                        <i class="fas fa-envelope" style="color: #3498db;"></i> 
                        <?= htmlspecialchars($emp['email']) ?>
                    <?php else: ?>
                        <span style="color: #95a5a6;">-</span>
                    <?php endif; ?>
                </td>
                <td><strong><?= number_format($emp['salaire'], 0, ',', ' ') ?> FCFA</strong></td>
                <td><?= date('d/m/Y', strtotime($emp['date_embauche'])) ?></td>
                <td>
                    <span class="status-badge status-<?= $emp['statut'] ?>">
                        <?= ucfirst($emp['statut']) ?>
                    </span>
                </td>
                <td>
                    <a href="edit.php?id=<?= $emp['id_employe'] ?>" style="color: #3498db;">
                        <i class="fas fa-edit"></i> Modifier
                    </a> |
                    <a href="delete.php?id=<?= $emp['id_employe'] ?>" 
                       onclick="return confirm('Supprimer cet employé ?')"
                       style="color: #e74c3c;">
                        <i class="fas fa-trash"></i> Supprimer
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php include '../templates/footer.php'; ?>