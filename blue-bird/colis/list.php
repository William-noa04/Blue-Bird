<?php
session_start();
require_once '../auth/check_auth.php';
requireAdmin();

require_once '../config/db.php';

// Récupération des colis avec infos voyage
$sql = "SELECT c.*, v.depart, v.destination, v.date_depart 
        FROM colis c
        LEFT JOIN voyages v ON c.id_voyage = v.id_voyage
        ORDER BY c.date_envoi DESC";
$colis = $pdo->query($sql)->fetchAll();

// Statistiques
$stats = [];
$stats['total'] = count($colis);
$stats['en_transit'] = count(array_filter($colis, fn($c) => $c['statut'] === 'en_transit'));
$stats['livres'] = count(array_filter($colis, fn($c) => $c['statut'] === 'livre'));
$stats['revenu'] = array_sum(array_column($colis, 'prix'));
?>

<?php include '../templates/header.php'; ?>

<h2><i class="fas fa-box"></i> Gestion des Colis</h2>

<style>
    .tracking-badge {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 8px 15px;
        border-radius: 50px;
        font-weight: bold;
        font-family: monospace;
        letter-spacing: 1px;
    }
    
    .status-badge {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 0.85em;
        font-weight: 600;
    }
    
    .status-en_attente { background: #fff3cd; color: #856404; }
    .status-en_transit { background: #cfe2ff; color: #084298; }
    .status-livre { background: #d1e7dd; color: #0f5132; }
    .status-annule { background: #f8d7da; color: #842029; }
</style>

<!-- Statistiques -->
<div class="stats-row" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; margin-bottom: 30px;">
    <div class="stat-box" style="background: linear-gradient(135deg, #f8f9fa, #fff); padding: 20px; border-radius: 10px; border-left: 4px solid #3498db; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <h3 style="color: #7f8c8d; font-size: 0.9em; margin: 0 0 10px 0;">
            <i class="fas fa-box"></i> Total Colis
        </h3>
        <p style="font-size: 2em; font-weight: bold; color: #2c3e50; margin: 0;"><?= $stats['total'] ?></p>
    </div>
    
    <div class="stat-box" style="background: linear-gradient(135deg, #f8f9fa, #fff); padding: 20px; border-radius: 10px; border-left: 4px solid #f39c12; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <h3 style="color: #7f8c8d; font-size: 0.9em; margin: 0 0 10px 0;">
            <i class="fas fa-truck"></i> En Transit
        </h3>
        <p style="font-size: 2em; font-weight: bold; color: #2c3e50; margin: 0;"><?= $stats['en_transit'] ?></p>
    </div>
    
    <div class="stat-box" style="background: linear-gradient(135deg, #f8f9fa, #fff); padding: 20px; border-radius: 10px; border-left: 4px solid #27ae60; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <h3 style="color: #7f8c8d; font-size: 0.9em; margin: 0 0 10px 0;">
            <i class="fas fa-check-circle"></i> Livrés
        </h3>
        <p style="font-size: 2em; font-weight: bold; color: #2c3e50; margin: 0;"><?= $stats['livres'] ?></p>
    </div>
    
    <div class="stat-box" style="background: linear-gradient(135deg, #f8f9fa, #fff); padding: 20px; border-radius: 10px; border-left: 4px solid #9b59b6; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <h3 style="color: #7f8c8d; font-size: 0.9em; margin: 0 0 10px 0;">
            <i class="fas fa-coins"></i> Revenu Total
        </h3>
        <p style="font-size: 2em; font-weight: bold; color: #2c3e50; margin: 0;"><?= number_format($stats['revenu'], 0, ',', ' ') ?> F</p>
    </div>
</div>

<div style="display: flex; gap: 15px; margin-bottom: 20px;">
    <a href="add.php" class="btn btn-success">
        <i class="fas fa-plus-circle"></i> Nouveau Colis
    </a>
    <a href="tracking.php" class="btn" style="background: linear-gradient(135deg, #9b59b6, #8e44ad);">
        <i class="fas fa-search-location"></i> Suivre un Colis
    </a>
</div>

<table>
    <thead>
        <tr>
            <th>N° Suivi</th>
            <th>Expéditeur</th>
            <th>Destinataire</th>
            <th>Voyage</th>
            <th>Description</th>
            <th>Poids</th>
            <th>Prix</th>
            <th>Date Envoi</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($colis)): ?>
            <tr>
                <td colspan="10" style="text-align: center; padding: 40px; color: #7f8c8d;">
                    <i class="fas fa-box-open" style="font-size: 3em; margin-bottom: 15px; display: block;"></i>
                    Aucun colis enregistré
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($colis as $c): ?>
            <tr>
                <td>
                    <span class="tracking-badge">
                        <?= htmlspecialchars($c['numero_suivi']) ?>
                    </span>
                </td>
                <td>
                    <strong><?= htmlspecialchars($c['expediteur_nom']) ?></strong><br>
                    <small style="color: #7f8c8d;">
                        <i class="fas fa-phone"></i> <?= htmlspecialchars($c['expediteur_tel']) ?>
                    </small>
                </td>
                <td>
                    <strong><?= htmlspecialchars($c['destinataire_nom']) ?></strong><br>
                    <small style="color: #7f8c8d;">
                        <i class="fas fa-phone"></i> <?= htmlspecialchars($c['destinataire_tel']) ?>
                    </small>
                </td>
                <td>
                    <?php if ($c['depart']): ?>
                        <strong><?= htmlspecialchars($c['depart']) ?></strong> → 
                        <?= htmlspecialchars($c['destination']) ?><br>
                        <small style="color: #7f8c8d;">
                            <?= date('d/m/Y', strtotime($c['date_depart'])) ?>
                        </small>
                    <?php else: ?>
                        <span style="color: #95a5a6;">-</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?= htmlspecialchars(substr($c['description'], 0, 50)) ?>
                    <?= strlen($c['description']) > 50 ? '...' : '' ?>
                </td>
                <td><?= $c['poids'] ? number_format($c['poids'], 1) . ' kg' : '-' ?></td>
                <td><strong><?= number_format($c['prix'], 0, ',', ' ') ?> F</strong></td>
                <td><?= date('d/m/Y H:i', strtotime($c['date_envoi'])) ?></td>
                <td>
                    <span class="status-badge status-<?= $c['statut'] ?>">
                        <?php
                        $status_labels = [
                            'en_attente' => 'En Attente',
                            'en_transit' => 'En Transit',
                            'livre' => 'Livré',
                            'annule' => 'Annulé'
                        ];
                        echo $status_labels[$c['statut']] ?? $c['statut'];
                        ?>
                    </span>
                </td>
                <td>
                    <a href="edit.php?id=<?= $c['id_colis'] ?>" style="color: #3498db;">
                        <i class="fas fa-edit"></i> Modifier
                    </a> |
                    <a href="delete.php?id=<?= $c['id_colis'] ?>" 
                       onclick="return confirm('Supprimer ce colis ?')"
                       style="color: #e74c3c;">
                        <i class="fas fa-trash"></i>
                    </a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<?php include '../templates/footer.php'; ?>