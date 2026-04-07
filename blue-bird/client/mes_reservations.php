<?php
session_start();
require_once '../auth/check_auth.php';
requireClient();

require_once '../config/db.php';

$user = getCurrentUser();

// Récupérer toutes les réservations du client
$sql = "SELECT r.*, 
        v.depart AS voyage_depart, v.destination AS voyage_destination, v.date_depart AS voyage_date,
        vr.depart AS retour_depart, vr.destination AS retour_destination, vr.date_depart AS retour_date
        FROM reservations r
        LEFT JOIN voyages v ON r.id_voyage = v.id_voyage
        LEFT JOIN voyages vr ON r.id_voyage_retour = vr.id_voyage
        WHERE r.email = ?
        ORDER BY r.date_reservation DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute([$user['email']]);
$reservations = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Réservations - Blue blird</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
        }
        
        .header-client {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            padding: 20px 0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .header-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 1.5em;
            font-weight: bold;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .btn-logout {
            padding: 10px 20px;
            background: rgba(255,255,255,0.2);
            border: 2px solid white;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-logout:hover {
            background: white;
            color: #3498db;
        }
        
        .nav-client {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
        }
        
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 5px;
        }
        
        .nav-menu a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 15px 20px;
            color: #555;
            text-decoration: none;
            transition: all 0.3s ease;
            border-bottom: 3px solid transparent;
        }
        
        .nav-menu a:hover,
        .nav-menu a.active {
            color: #3498db;
            border-bottom-color: #3498db;
            background: rgba(52, 152, 219, 0.05);
        }
        
        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 30px;
        }
        
        h2 {
            color: #2c3e50;
            margin-bottom: 30px;
            font-size: 2em;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .reservation-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border-left: 5px solid #3498db;
        }
        
        .reservation-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(0,0,0,0.12);
        }
        
        .reservation-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #ecf0f1;
        }
        
        .reservation-number {
            font-size: 1.3em;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .reservation-status {
            padding: 8px 18px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 0.9em;
        }
        
        .status-confirmee { background: #d1e7dd; color: #0f5132; }
        .status-en_attente { background: #fff3cd; color: #856404; }
        .status-annulee { background: #f8d7da; color: #842029; }
        
        .reservation-body {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }
        
        .voyage-info {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        
        .voyage-route {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            padding: 20px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .route-text {
            font-size: 1.3em;
            font-weight: bold;
        }
        
        .voyage-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }
        
        .detail-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
        }
        
        .detail-label {
            color: #7f8c8d;
            font-size: 0.85em;
            margin-bottom: 5px;
        }
        
        .detail-value {
            color: #2c3e50;
            font-weight: bold;
            font-size: 1.1em;
        }
        
        .reservation-actions {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }
        
        .btn-action {
            padding: 12px 20px;
            text-align: center;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .btn-billet {
            background: linear-gradient(135deg, #27ae60, #229954);
            color: white;
        }
        
        .btn-billet:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
        }
        
        @media (max-width: 768px) {
            .reservation-body { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    
    <!-- Header -->
    <header class="header-client">
        <div class="header-content">
            <div class="logo">
                <i class="fas fa-bus-alt"></i>
                <span>Blue blird</span>
            </div>
            <div class="user-info">
                <span><?= htmlspecialchars($user['name']) ?></span>
                <a href="../auth/logout.php" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Déconnexion</span>
                </a>
            </div>
        </div>
    </header>
    
    <!-- Navigation -->
    <nav class="nav-client">
        <div class="nav-container">
            <ul class="nav-menu">
                <li><a href="dashboard.php"><i class="fas fa-home"></i> Accueil</a></li>
                <li><a href="mes_reservations.php" class="active"><i class="fas fa-ticket-alt"></i> Mes Réservations</a></li>
                <li><a href="../reservations/create.php"><i class="fas fa-plus-circle"></i> Nouvelle Réservation</a></li>
                <li><a href="../localisation/map.php"><i class="fas fa-map-marker-alt"></i> Nous Trouver</a></li>
                <li><a href="profil.php"><i class="fas fa-user-cog"></i> Mon Profil</a></li>
            </ul>
        </div>
    </nav>
    
    <!-- Contenu -->
    <div class="container">
        
        <h2><i class="fas fa-list"></i> Mes Réservations</h2>
        
        <?php if (empty($reservations)): ?>
            <div style="text-align: center; padding: 60px; background: white; border-radius: 15px; box-shadow: 0 4px 15px rgba(0,0,0,0.08);">
                <i class="fas fa-inbox" style="font-size: 5em; color: #bdc3c7; margin-bottom: 20px;"></i>
                <h3 style="color: #7f8c8d; margin-bottom: 15px;">Aucune réservation</h3>
                <p style="color: #95a5a6; margin-bottom: 25px;">Vous n'avez pas encore effectué de réservation.</p>
                <a href="../reservations/create.php" class="btn-action btn-billet" style="max-width: 300px; margin: 0 auto;">
                    <i class="fas fa-plus-circle"></i> Effectuer ma première réservation
                </a>
            </div>
        <?php else: ?>
            <?php foreach ($reservations as $res): ?>
            <div class="reservation-card">
                
                <!-- En-tête -->
                <div class="reservation-header">
                    <div class="reservation-number">
                        <i class="fas fa-ticket-alt"></i>
                        Réservation #<?= str_pad($res['id_reservation'], 6, '0', STR_PAD_LEFT) ?>
                    </div>
                    <div class="reservation-status status-<?= $res['statut'] ?>">
                        <?= ucfirst($res['statut']) ?>
                    </div>
                </div>
                
                <!-- Corps -->
                <div class="reservation-body">
                    
                    <!-- Informations voyage -->
                    <div class="voyage-info">
                        
                        <!-- Voyage aller -->
                        <div class="voyage-route">
                            <div>
                                <div style="font-size: 0.85em; opacity: 0.9; margin-bottom: 5px;">
                                    ✈️ VOYAGE ALLER
                                </div>
                                <div class="route-text">
                                    <?= htmlspecialchars($res['voyage_depart']) ?> → <?= htmlspecialchars($res['voyage_destination']) ?>
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-size: 1.2em; font-weight: bold;">
                                    <?= date('d/m/Y', strtotime($res['voyage_date'])) ?>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Voyage retour si applicable -->
                        <?php if ($res['type_billet'] === 'aller-retour' && $res['retour_depart']): ?>
                        <div class="voyage-route" style="background: linear-gradient(135deg, #9b59b6, #8e44ad);">
                            <div>
                                <div style="font-size: 0.85em; opacity: 0.9; margin-bottom: 5px;">
                                    🔄 VOYAGE RETOUR
                                </div>
                                <div class="route-text">
                                    <?= htmlspecialchars($res['retour_depart']) ?> → <?= htmlspecialchars($res['retour_destination']) ?>
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-size: 1.2em; font-weight: bold;">
                                    <?= date('d/m/Y', strtotime($res['retour_date'])) ?>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Détails -->
                        <div class="voyage-details">
                            <div class="detail-item">
                                <div class="detail-label">Type de Billet</div>
                                <div class="detail-value">
                                    <?= $res['type_billet'] === 'aller-retour' ? '⇄ A/R' : '→ A/S' ?>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Nombre de Places</div>
                                <div class="detail-value"><?= $res['nombre_places'] ?></div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Prix Total</div>
                                <div class="detail-value" style="color: #27ae60;">
                                    <?= number_format($res['prix_total'], 0, ',', ' ') ?> F
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-label">Date de Réservation</div>
                                <div class="detail-value" style="font-size: 0.95em;">
                                    <?= date('d/m/Y', strtotime($res['date_reservation'])) ?>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    
                    <!-- Actions -->
                    <div class="reservation-actions">
                        <a href="../reservations/billet.php?id=<?= $res['id_reservation'] ?>" class="btn-action btn-billet">
                            <i class="fas fa-ticket-alt"></i> Voir mon Billet
                        </a>
                    </div>
                    
                </div>
                
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
        
    </div>
    
</body>
</html>