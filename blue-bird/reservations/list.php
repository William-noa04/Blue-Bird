<?php
require_once '../config/db.php';

// Récupération des réservations avec les infos des voyages
$sql = "SELECT 
            r.*,
            v.depart AS voyage_depart,
            v.destination AS voyage_destination,
            v.date_depart AS voyage_date,
            vr.depart AS retour_depart,
            vr.destination AS retour_destination,
            vr.date_depart AS retour_date
        FROM reservations r
        LEFT JOIN voyages v ON r.id_voyage = v.id_voyage
        LEFT JOIN voyages vr ON r.id_voyage_retour = vr.id_voyage
        ORDER BY r.date_reservation DESC";

$stmt = $pdo->query($sql);
$reservations = $stmt->fetchAll();
?>

<?php include '../templates/header.php'; ?>

<h2>📋 Liste des Réservations</h2>
<a href="create.php" class="btn">➕ Nouvelle Réservation</a>

<table>
    <thead>
        <tr>
            <th>N°</th>
            <th>Client</th>
            <th>Contact</th>
            <th>Voyage Aller</th>
            <th>Voyage Retour</th>
            <th>Places</th>
            <th>Prix Total</th>
            <th>Type</th>
            <th>Statut</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($reservations)): ?>
            <tr>
                <td colspan="11" style="text-align: center; padding: 30px; color: #7f8c8d;">
                    Aucune réservation enregistrée
                </td>
            </tr>
        <?php else: ?>
            <?php foreach ($reservations as $r): ?>
            <tr>
                <td><strong>#<?= htmlspecialchars($r['id_reservation']) ?></strong></td>
                <td>
                    <?= htmlspecialchars($r['prenom_client']) ?> 
                    <?= htmlspecialchars($r['nom_client']) ?>
                </td>
                <td>
                    <?= htmlspecialchars($r['telephone']) ?><br>
                    <small><?= htmlspecialchars($r['email'] ?? '') ?></small>
                </td>
                <td>
                    <strong><?= htmlspecialchars($r['voyage_depart']) ?></strong> → 
                    <?= htmlspecialchars($r['voyage_destination']) ?><br>
                    <small>📅 <?= date('d/m/Y', strtotime($r['voyage_date'])) ?></small>
                </td>
                <td>
                    <?php if ($r['type_billet'] === 'aller-retour' && $r['retour_depart']): ?>
                        <strong><?= htmlspecialchars($r['retour_depart']) ?></strong> → 
                        <?= htmlspecialchars($r['retour_destination']) ?><br>
                        <small>📅 <?= date('d/m/Y', strtotime($r['retour_date'])) ?></small>
                    <?php else: ?>
                        <span style="color: #95a5a6;">-</span>
                    <?php endif; ?>
                </td>
                <td style="text-align: center;">
                    <strong><?= htmlspecialchars($r['nombre_places']) ?></strong>
                </td>
                <td style="text-align: right;">
                    <strong><?= number_format($r['prix_total'], 0, ',', ' ') ?> FCFA</strong>
                </td>
                <td>
                    <span style="padding: 5px 10px; border-radius: 4px; font-size: 11px; 
                        background: <?= $r['type_billet'] === 'aller-retour' ? '#3498db' : '#95a5a6' ?>; color: white;">
                        <?= $r['type_billet'] === 'aller-retour' ? '⇄ A/R' : '→ A/S' ?>
                    </span>
                </td>
                <td>
                    <?php
                    $statut_colors = [
                        'confirmee' => '#27ae60',
                        'en_attente' => '#f39c12',
                        'annulee' => '#e74c3c'
                    ];
                    $color = $statut_colors[$r['statut']] ?? '#95a5a6';
                    ?>
                    <span style="padding: 5px 10px; border-radius: 4px; font-size: 11px; 
                        background: <?= $color ?>; color: white;">
                        <?= strtoupper($r['statut']) ?>
                    </span>
                </td>
                <td>
                    <small><?= date('d/m/Y H:i', strtotime($r['date_reservation'])) ?></small>
                </td>
                <td>
                    <a href="billet.php?id=<?= $r['id_reservation'] ?>" 
                       style="color: #27ae60;" title="Voir le billet">🎫 Billet</a> |
                    <a href="delete.php?id=<?= $r['id_reservation'] ?>" 
                       onclick="return confirm('Supprimer cette réservation ?')"
                       style="color: #e74c3c;">❌ Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>
        <?php endif; ?>
    </tbody>
</table>

<div style="margin-top: 20px; padding: 15px; background: #ecf0f1; border-radius: 5px;">
    <strong>📊 Statistiques :</strong>
    Total des réservations : <strong><?= count($reservations) ?></strong>
    <?php
    $total_revenu = array_sum(array_column($reservations, 'prix_total'));
    $confirmees = count(array_filter($reservations, fn($r) => $r['statut'] === 'confirmee'));
    ?>
    | Confirmées : <strong style="color: #27ae60;"><?= $confirmees ?></strong>
    | Revenu total : <strong style="color: #27ae60;"><?= number_format($total_revenu, 0, ',', ' ') ?> FCFA</strong>
</div>

<?php include '../templates/footer.php'; ?>