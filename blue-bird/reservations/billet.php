<?php
/**
 * Version simplifiée sans bibliothèque externe
 * Génère un PDF basique en utilisant l'impression du navigateur
 */
require_once '../config/db.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die('ID de réservation manquant');
}

// Récupération des détails
$sql = "SELECT 
            r.*,
            v.depart AS voyage_depart,
            v.destination AS voyage_destination,
            v.date_depart AS voyage_date,
            v.heure_depart AS voyage_heure,
            b.immatriculation AS bus_numero,
            b.marque AS bus_marque,
            vr.depart AS retour_depart,
            vr.destination AS retour_destination,
            vr.date_depart AS retour_date,
            vr.heure_depart AS retour_heure,
            br.immatriculation AS bus_retour_numero
        FROM reservations r
        LEFT JOIN voyages v ON r.id_voyage = v.id_voyage
        LEFT JOIN bus b ON v.id_bus = b.id_bus
        LEFT JOIN voyages vr ON r.id_voyage_retour = vr.id_voyage
        LEFT JOIN bus br ON vr.id_bus = br.id_bus
        WHERE r.id_reservation = ?";

$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$reservation = $stmt->fetch();

if (!$reservation) {
    die('Réservation introuvable');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Billet #<?= str_pad($reservation['id_reservation'], 6, '0', STR_PAD_LEFT) ?></title>
    <style>
        @page { size: A4; margin: 0; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: Arial, sans-serif; 
            background: white;
            padding: 20mm;
        }
        .billet {
            border: 2px solid #2c3e50;
            border-radius: 10px;
            overflow: hidden;
        }
        .header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .numero {
            background: #f39c12;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 20px;
            font-weight: bold;
        }
        .content { padding: 20px; }
        .section {
            margin-bottom: 20px;
            padding: 15px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 2px solid #3498db;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px dashed #ddd;
        }
        .info-row:last-child { border-bottom: none; }
        .label { color: #7f8c8d; font-weight: 600; }
        .value { color: #2c3e50; font-weight: bold; }
        .trajet {
            background: #3498db;
            color: white;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            text-align: center;
        }
        .trajet-retour { background: #9b59b6; }
        .prix-total {
            background: #27ae60;
            color: white;
            padding: 15px;
            text-align: center;
            border-radius: 5px;
            font-size: 20px;
            font-weight: bold;
        }
        .footer {
            background: #ecf0f1;
            padding: 15px;
            text-align: center;
            color: #7f8c8d;
            font-size: 11px;
            margin-top: 20px;
        }
        @media print {
            body { padding: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="billet">
        <div class="header">
            <h1>🚌 BLUE blird</h1>
            <p>Agence de Voyage - Cameroun</p>
        </div>
        
        <div class="numero">
            BILLET N° <?= str_pad($reservation['id_reservation'], 6, '0', STR_PAD_LEFT) ?>
        </div>
        
        <div class="content">
            <div class="section">
                <div class="section-title">👤 Informations Passager</div>
                <div class="info-row">
                    <span class="label">Nom complet :</span>
                    <span class="value">
                        <?= htmlspecialchars($reservation['prenom_client'] . ' ' . $reservation['nom_client']) ?>
                    </span>
                </div>
                <div class="info-row">
                    <span class="label">Téléphone :</span>
                    <span class="value"><?= htmlspecialchars($reservation['telephone']) ?></span>
                </div>
                <div class="info-row">
                    <span class="label">Nombre de places :</span>
                    <span class="value"><?= $reservation['nombre_places'] ?></span>
                </div>
                <div class="info-row">
                    <span class="label">Type :</span>
                    <span class="value">
                        <?= $reservation['type_billet'] === 'aller-retour' ? '⇄ Aller-Retour' : '→ Aller Simple' ?>
                    </span>
                </div>
            </div>
            
            <div class="trajet">
                <div style="font-weight: bold; margin-bottom: 10px;">✈️ VOYAGE ALLER</div>
                <div style="font-size: 18px; margin: 10px 0;">
                    <?= htmlspecialchars($reservation['voyage_depart']) ?> → 
                    <?= htmlspecialchars($reservation['voyage_destination']) ?>
                </div>
                <div>📅 <?= date('d/m/Y', strtotime($reservation['voyage_date'])) ?></div>
                <div>🚌 Bus : <?= htmlspecialchars($reservation['bus_numero']) ?></div>
            </div>
            
            <?php if ($reservation['type_billet'] === 'aller-retour' && $reservation['retour_depart']): ?>
            <div class="trajet trajet-retour">
                <div style="font-weight: bold; margin-bottom: 10px;">🔄 VOYAGE RETOUR</div>
                <div style="font-size: 18px; margin: 10px 0;">
                    <?= htmlspecialchars($reservation['retour_depart']) ?> → 
                    <?= htmlspecialchars($reservation['retour_destination']) ?>
                </div>
                <div>📅 <?= date('d/m/Y', strtotime($reservation['retour_date'])) ?></div>
                <div>🚌 Bus : <?= htmlspecialchars($reservation['bus_retour_numero']) ?></div>
            </div>
            <?php endif; ?>
            
            <div class="prix-total">
                💰 PRIX TOTAL : <?= number_format($reservation['prix_total'], 0, ',', ' ') ?> FCFA
            </div>
            
            <div style="text-align: center; margin-top: 15px; color: #7f8c8d; font-size: 11px;">
                Réservation du <?= date('d/m/Y à H:i', strtotime($reservation['date_reservation'])) ?>
            </div>
        </div>
        
        <div class="footer">
            <p><strong>Conditions :</strong> Présentez-vous 30 min avant • Pièce d'identité obligatoire</p>
            <p>📞 +237 655 96 23 84 | 📧 contact@blueblird.cm</p>
        </div>
    </div>
    
    <div class="no-print" style="text-align: center; margin-top: 20px;">
        <button onclick="window.print()" style="padding: 12px 30px; background: #27ae60; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px;">
            📄 Générer PDF 
        </button>
        <a href="list.php" style="display: inline-block; padding: 12px 30px; background: #3498db; color: white; text-decoration: none; border-radius: 5px; margin-left: 10px;">
            ← Retour
        </a>
    </div>
    
    <script>
        // Auto-ouvrir la fenêtre d'impression si paramètre présent
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('auto') === '1') {
            window.print();
        }
    </script>
</body>
</html>