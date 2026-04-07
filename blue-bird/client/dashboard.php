<?php
session_start();
require_once '../auth/check_auth.php';
requireClient();

require_once '../config/db.php';

$user = getCurrentUser();

// Récupérer les réservations du client
$sql = "SELECT r.*, v.depart, v.destination, v.date_depart, v.prix 
        FROM reservations r
        LEFT JOIN voyages v ON r.id_voyage = v.id_voyage
        WHERE r.email = ?
        ORDER BY r.date_reservation DESC
        LIMIT 5";
$stmt = $pdo->prepare($sql);
$stmt->execute([$user['email']]);
$mes_reservations = $stmt->fetchAll();

// Statistiques du client
$stats = [];
$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM reservations WHERE email = ?");
$stmt->execute([$user['email']]);
$stats['total_reservations'] = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT SUM(prix_total) as total FROM reservations WHERE email = ? AND statut = 'confirmee'");
$stmt->execute([$user['email']]);
$stats['total_depense'] = $stmt->fetch()['total'] ?? 0;

// Prochains voyages disponibles
$voyages_sql = "SELECT v.*, b.immatriculation 
                FROM voyages v
                LEFT JOIN bus b ON v.id_bus = b.id_bus
                WHERE v.date_depart >= CURDATE()
                ORDER BY v.date_depart ASC
                LIMIT 6";
$voyages_disponibles = $pdo->query($voyages_sql)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Espace - Blue blird</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
        }
        
        /* Header Client */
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
        
        .user-avatar {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3em;
            border: 2px solid white;
        }
        
        .user-details h3 {
            font-size: 1em;
            margin-bottom: 3px;
        }
        
        .user-details span {
            font-size: 0.85em;
            opacity: 0.9;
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
        
        /* Navigation Client */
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
        
        /* Container */
        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 30px;
        }
        
        /* Welcome Section */
        .welcome-banner {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            border-radius: 15px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .welcome-text h1 {
            font-size: 2.5em;
            margin-bottom: 10px;
        }
        
        .welcome-text p {
            font-size: 1.2em;
            opacity: 0.9;
        }
        
        .quick-action {
            display: flex;
            gap: 15px;
        }
        
        .quick-btn {
            padding: 15px 30px;
            background: white;
            color: #667eea;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .quick-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        }
        
        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        
        .stat-icon {
            width: 70px;
            height: 70px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2em;
            color: white;
        }
        
        .stat-icon.blue { background: linear-gradient(135deg, #3498db, #2980b9); }
        .stat-icon.green { background: linear-gradient(135deg, #27ae60, #229954); }
        
        .stat-info h3 {
            color: #7f8c8d;
            font-size: 0.9em;
            margin-bottom: 5px;
        }
        
        .stat-info p {
            font-size: 2em;
            font-weight: bold;
            color: #2c3e50;
        }
        
        /* Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 30px;
        }
        
        .content-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        
        .content-card h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 1.5em;
        }
        
        /* Table */
        .table-reservations {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
        }
        
        .table-reservations thead th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            color: #7f8c8d;
            font-size: 0.9em;
            text-transform: uppercase;
        }
        
        .table-reservations tbody tr {
            background: #fff;
            transition: all 0.2s ease;
        }
        
        .table-reservations tbody tr:hover {
            transform: scale(1.02);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        .table-reservations tbody td {
            padding: 15px 12px;
            border-top: 1px solid #ecf0f1;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .table-reservations tbody td:first-child {
            border-left: 3px solid #3498db;
            border-radius: 8px 0 0 8px;
        }
        
        .table-reservations tbody td:last-child {
            border-right: 1px solid #ecf0f1;
            border-radius: 0 8px 8px 0;
        }
        
        .badge {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
        }
        
        .badge-success { background: #d4edda; color: #155724; }
        
        /* Voyages Grid */
        .voyages-grid {
            display: grid;
            gap: 15px;
        }
        
        .voyage-item {
            padding: 15px;
            background: #f8f9fa;
            border-radius: 10px;
            border-left: 4px solid #3498db;
            transition: all 0.3s ease;
        }
        
        .voyage-item:hover {
            background: #e9ecef;
            transform: translateX(5px);
        }
        
        .voyage-route {
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 8px;
        }
        
        .voyage-details {
            display: flex;
            justify-content: space-between;
            font-size: 0.9em;
            color: #7f8c8d;
        }
        
        @media (max-width: 768px) {
            .content-grid { grid-template-columns: 1fr; }
            .welcome-banner { flex-direction: column; text-align: center; }
            .quick-action { flex-direction: column; width: 100%; }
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
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="user-details">
                    <h3><?= htmlspecialchars($user['name']) ?></h3>
                    <span><i class="fas fa-circle" style="font-size: 0.5em; color: #27ae60;"></i> En ligne</span>
                </div>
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
                <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i> Accueil</a></li>
                <li><a href="mes_reservations.php"><i class="fas fa-ticket-alt"></i> Mes Réservations</a></li>
                <li><a href="../reservations/create.php"><i class="fas fa-plus-circle"></i> Nouvelle Réservation</a></li>
                <li><a href="../localisation/map.php"><i class="fas fa-map-marker-alt"></i> Nous Trouver</a></li>
                <li><a href="profil.php"><i class="fas fa-user-cog"></i> Mon Profil</a></li>
            </ul>
        </div>
    </nav>
    
    <!-- Contenu -->
    <div class="container">
        
        <!-- Bannière de bienvenue -->
        <div class="welcome-banner">
            <div class="welcome-text">
                <h1>👋 Bienvenue, <?= htmlspecialchars(explode(' ', $user['name'])[0]) ?> !</h1>
                <p>Gérez vos réservations et profitez de nos services</p>
            </div>
            <div class="quick-action">
                <a href="../reservations/create.php" class="quick-btn">
                    <i class="fas fa-ticket-alt"></i> Réserver un Billet
                </a>
                <a href="../localisation/map.php" class="quick-btn">
                    <i class="fas fa-map-marked-alt"></i> Nous Trouver
                </a>
            </div>
        </div>
        
        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon blue">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <div class="stat-info">
                    <h3>Mes Réservations</h3>
                    <p><?= $stats['total_reservations'] ?></p>
                </div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon green">
                    <i class="fas fa-coins"></i>
                </div>
                <div class="stat-info">
                    <h3>Total Dépensé</h3>
                    <p><?= number_format($stats['total_depense'], 0, ',', ' ') ?> F</p>
                </div>
            </div>
        </div>
        
        <!-- Contenu en grille -->
        <div class="content-grid">
            
            <!-- Mes dernières réservations -->
            <div class="content-card">
                <h2><i class="fas fa-history"></i> Mes Dernières Réservations</h2>
                
                <?php if (empty($mes_reservations)): ?>
                    <p style="text-align: center; color: #7f8c8d; padding: 40px;">
                        <i class="fas fa-inbox" style="font-size: 3em; margin-bottom: 15px; display: block;"></i>
                        Aucune réservation pour le moment.<br>
                        <a href="../reservations/create.php" style="color: #3498db; text-decoration: none; margin-top: 10px; display: inline-block;">
                            Effectuer ma première réservation
                        </a>
                    </p>
                <?php else: ?>
                    <table class="table-reservations">
                        <thead>
                            <tr>
                                <th>Trajet</th>
                                <th>Date</th>
                                <th>Places</th>
                                <th>Prix</th>
                                <th>Statut</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($mes_reservations as $res): ?>
                            <tr>
                                <td>
                                    <strong><?= htmlspecialchars($res['depart']) ?></strong> → 
                                    <?= htmlspecialchars($res['destination']) ?>
                                </td>
                                <td><?= date('d/m/Y', strtotime($res['date_depart'])) ?></td>
                                <td><?= $res['nombre_places'] ?></td>
                                <td><strong><?= number_format($res['prix_total'], 0, ',', ' ') ?> F</strong></td>
                                <td><span class="badge badge-success"><?= ucfirst($res['statut']) ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <a href="mes_reservations.php" style="display: block; text-align: center; margin-top: 20px; color: #3498db; text-decoration: none;">
                        Voir toutes mes réservations →
                    </a>
                <?php endif; ?>
            </div>
            
            <!-- Voyages disponibles -->
            <div class="content-card">
                <h2><i class="fas fa-route"></i> Voyages Disponibles</h2>
                
                <div class="voyages-grid">
                    <?php foreach ($voyages_disponibles as $voyage): ?>
                    <div class="voyage-item">
                        <div class="voyage-route">
                            <?= htmlspecialchars($voyage['depart']) ?> → <?= htmlspecialchars($voyage['destination']) ?>
                        </div>
                        <div class="voyage-details">
                            <span><i class="fas fa-calendar"></i> <?= date('d/m/Y', strtotime($voyage['date_depart'])) ?></span>
                            <span><strong><?= number_format($voyage['prix'], 0, ',', ' ') ?> F</strong></span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <a href="../reservations/create.php" style="display: block; text-align: center; margin-top: 20px; padding: 12px; background: #3498db; color: white; text-decoration: none; border-radius: 8px;">
                    <i class="fas fa-ticket-alt"></i> Réserver Maintenant
                </a>
            </div>
            
        </div>
        
    </div>
    
</body>
</html>