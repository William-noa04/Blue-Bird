<?php
require_once 'config/db.php';

// Statistiques pour le dashboard
$stats = [];

// Total des bus
$stmt = $pdo->query("SELECT COUNT(*) as total FROM bus");
$stats['bus'] = $stmt->fetch()['total'];

// Total des voyages
$stmt = $pdo->query("SELECT COUNT(*) as total FROM voyages WHERE date_depart >= CURDATE()");
$stats['voyages'] = $stmt->fetch()['total'];

// Total des réservations
$stmt = $pdo->query("SELECT COUNT(*) as total FROM reservations");
$stats['reservations'] = $stmt->fetch()['total'];

// Revenu total
$stmt = $pdo->query("SELECT SUM(prix_total) as total FROM reservations WHERE statut = 'confirmee'");
$stats['revenu'] = $stmt->fetch()['total'] ?? 0;

// Dernières réservations
$stmt = $pdo->query("SELECT r.*, v.depart, v.destination, v.date_depart 
                     FROM reservations r
                     LEFT JOIN voyages v ON r.id_voyage = v.id_voyage
                     ORDER BY r.date_reservation DESC LIMIT 5");
$dernieres_reservations = $stmt->fetchAll();

// Prochains voyages
$stmt = $pdo->query("SELECT v.*, b.immatriculation 
                     FROM voyages v
                     LEFT JOIN bus b ON v.id_bus = b.id_bus
                     WHERE v.date_depart >= CURDATE()
                     ORDER BY v.date_depart ASC LIMIT 5");
$prochains_voyages = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue blird - Système de Gestion</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            color: #333;
        }
        
        /* VERSION AVEC IMAGE TRÈS VISIBLE */
 .hero {
            position: relative;
            height: 400px;
            background: linear-gradient(135deg, rgba(44, 62, 80, 0.95), rgba(52, 152, 219, 0.85)),
                        url('images/bus-hero.jpg') center/cover; /* Ajoutez votre image ici */
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            overflow: hidden;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 120"><path d="M0,0 Q300,100 600,50 T1200,0 L1200,120 L0,120 Z" fill="rgba(255,255,255,0.1)"/></svg>') bottom/cover;
        }
        
        .hero-content {
            position: relative;
            z-index: 1;
            max-width: 800px;
            padding: 0 20px;
        }
        
        .hero h1 {
            font-size: 3.5em;
            margin-bottom: 15px;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.3);
            animation: fadeInDown 0.8s ease;
        }
        
        .hero p {
            font-size: 1.3em;
            margin-bottom: 30px;
            opacity: 0.95;
            animation: fadeInUp 0.8s ease 0.2s both;
        }
        
        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 40px;
            margin-top: 30px;
            animation: fadeInUp 0.8s ease 0.4s both;
        }
        
        .hero-stat {
            text-align: center;
        }
        
        .hero-stat-number {
            font-size: 2.5em;
            font-weight: bold;
            display: block;
            text-shadow: 2px 2px 5px rgba(0,0,0,0.2);
        }
        
        .hero-stat-label {
            font-size: 0.9em;
            opacity: 0.9;
            margin-top: 5px;
        }
        
        
        /* Navigation */
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        
        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 15px 30px;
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
            color: #2c3e50;
        }
        
        .logo i {
            color: #3498db;
            font-size: 1.3em;
        }
        
        .nav-menu {
            display: flex;
            gap: 5px;
            list-style: none;
        }
        
        .nav-menu a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            color: #555;
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .nav-menu a:hover {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }
        
        .nav-menu a i {
            font-size: 1.1em;
        }
        
        /* Container principal */
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 30px;
        }
        
        /* Cards statistiques */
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
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: radial-gradient(circle, rgba(255,255,255,0.3) 0%, transparent 70%);
            border-radius: 50%;
            transform: translate(30%, -30%);
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        
        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8em;
            margin-bottom: 15px;
            color: white;
        }
        
        .stat-card.bus .stat-icon { background: linear-gradient(135deg, #3498db, #2980b9); }
        .stat-card.voyage .stat-icon { background: linear-gradient(135deg, #27ae60, #229954); }
        .stat-card.reservation .stat-icon { background: linear-gradient(135deg, #f39c12, #e67e22); }
        .stat-card.revenu .stat-icon { background: linear-gradient(135deg, #9b59b6, #8e44ad); }
        
        .stat-value {
            font-size: 2.5em;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .stat-label {
            color: #7f8c8d;
            font-size: 1em;
            font-weight: 500;
        }
        
        /* Section avec deux colonnes */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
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
            font-size: 1.5em;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .content-card h2 i {
            color: #3498db;
        }
        
        /* Table moderne */
        .modern-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 8px;
        }
        
        .modern-table thead th {
            background: #f8f9fa;
            padding: 12px;
            text-align: left;
            color: #7f8c8d;
            font-weight: 600;
            font-size: 0.9em;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .modern-table tbody tr {
            background: #fff;
            transition: all 0.2s ease;
        }
        
        .modern-table tbody tr:hover {
            background: #f8f9fa;
            transform: scale(1.01);
        }
        
        .modern-table tbody td {
            padding: 15px 12px;
            border-top: 1px solid #ecf0f1;
            border-bottom: 1px solid #ecf0f1;
        }
        
        .modern-table tbody td:first-child {
            border-left: 3px solid #3498db;
            border-radius: 8px 0 0 8px;
        }
        
        .modern-table tbody td:last-child {
            border-right: 1px solid #ecf0f1;
            border-radius: 0 8px 8px 0;
        }
        
        /* Badge */
        .badge {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85em;
            font-weight: 600;
        }
        
        .badge-success { background: #d4edda; color: #155724; }
        .badge-warning { background: #fff3cd; color: #856404; }
        .badge-info { background: #d1ecf1; color: #0c5460; }
        
        /* Boutons d'action */
        .action-buttons {
            display: flex;
            gap: 30px;
            justify-content: center;
            margin-top: 40px;
            flex-wrap: wrap;
        }
        
        .cta-button {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 18px 35px;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1.1em;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }
        
        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 25px rgba(52, 152, 219, 0.4);
        }
        
        .cta-button.secondary {
            background: linear-gradient(135deg, #27ae60, #229954);
            box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
        }
        
        .cta-button.secondary:hover {
            box-shadow: 0 6px 25px rgba(39, 174, 96, 0.4);
        }
        
        /* Footer */
        footer {
            background: #2c3e50;
            color: white;
            padding: 40px 30px;
            margin-top: 60px;
        }
        
        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
        }
        
        .footer-section h3 {
            margin-bottom: 20px;
            color: #3498db;
        }
        
        .footer-section p, .footer-section a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            line-height: 1.8;
            display: block;
        }
        
        .footer-section a:hover {
            color: #3498db;
        }
        
        .footer-bottom {
            text-align: center;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: rgba(255,255,255,0.6);
        }
        
        /* Animations */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero h1 { font-size: 2em; }
            .hero-stats { flex-direction: column; gap: 20px; }
            .content-grid { grid-template-columns: 1fr; }
            .nav-menu { flex-direction: column; }
            .action-buttons { flex-direction: column; }
        }
    </style>
</head>
<body>
    <!-- Hero Section -->
    <div class="hero">
        <div class="hero-content">
            <h1><i class="fas fa-bus"></i> Blue Bird Transport</h1>
            <p>Système de Gestion Professionnelle - Cameroun</p>
            <div class="hero-stats">
                <div class="hero-stat">
                    <span class="hero-stat-number"><?= $stats['bus'] ?></span>
                    <span class="hero-stat-label">Bus Actifs</span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-number"><?= $stats['voyages'] ?></span>
                    <span class="hero-stat-label">Voyages Programmés</span>
                </div>
                <div class="hero-stat">
                    <span class="hero-stat-number"><?= $stats['reservations'] ?></span>
                    <span class="hero-stat-label">Réservations</span>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">
                <i class="fas fa-bus-alt"></i>
                <span>Blue Bird</span>
            </div>
            <ul class="nav-menu">
                <li><a href="index.php"><i class="fas fa-home"></i> Accueil</a></li>
                <li><a href="bus/list.php"><i class="fas fa-bus"></i> Gestion Bus</a></li>
                <li><a href="voyages/voyage_list.php"><i class="fas fa-route"></i> Voyages</a></li>
                <li><a href="reservations/list.php"><i class="fas fa-ticket-alt"></i> Réservations</a></li>
                <li><a href="localisation/map.php"><i class="fas fa-map-marker-alt"></i> Localisation</a></li>
                <li><a href="employes/list.php"><i class="fas fa-users"></i> Employés</a></li>
                <li><a href="colis/list.php"><i class="fas fa-shipping-fast"></i> Colis</a></li>
            </ul>
        </div>
    </nav>
    
    <!-- Contenu Principal -->
    <div class="container">
        
        <!-- Statistiques -->
        <div class="stats-grid">
            <div class="stat-card bus">
                <div class="stat-icon">
                    <i class="fas fa-bus"></i>
                </div>
                <div class="stat-value"><?= $stats['bus'] ?></div>
                <div class="stat-label">Bus Disponibles</div>
            </div>
            
            <div class="stat-card voyage">
                <div class="stat-icon">
                    <i class="fas fa-route"></i>
                </div>
                <div class="stat-value"><?= $stats['voyages'] ?></div>
                <div class="stat-label">Voyages Actifs</div>
            </div>
            
            <div class="stat-card reservation">
                <div class="stat-icon">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <div class="stat-value"><?= $stats['reservations'] ?></div>
                <div class="stat-label">Réservations Totales</div>
            </div>
            
            <div class="stat-card revenu">
                <div class="stat-icon">
                    <i class="fas fa-coins"></i>
                </div>
                <div class="stat-value"><?= number_format($stats['revenu'], 0, ',', ' ') ?></div>
                <div class="stat-label">Revenu (FCFA)</div>
            </div>
        </div>
        
        <!-- Contenu en deux colonnes -->
        <div class="content-grid">
            
            <!-- Dernières Réservations -->
            <div class="content-card">
                <h2><i class="fas fa-clock"></i> Réservations Récentes</h2>
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Client</th>
                            <th>Trajet</th>
                            <th>Date</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($dernieres_reservations)): ?>
                            <tr><td colspan="4" style="text-align: center; color: #7f8c8d;">Aucune réservation</td></tr>
                        <?php else: ?>
                            <?php foreach ($dernieres_reservations as $res): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($res['prenom_client']) ?></strong></td>
                                <td><?= htmlspecialchars($res['depart']) ?> → <?= htmlspecialchars($res['destination']) ?></td>
                                <td><?= date('d/m/Y', strtotime($res['date_depart'])) ?></td>
                                <td><span class="badge badge-success"><?= ucfirst($res['statut']) ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Prochains Voyages -->
            <div class="content-card">
                <h2><i class="fas fa-calendar-alt"></i> Prochains Voyages</h2>
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Trajet</th>
                            <th>Date</th>
                            <th>Bus</th>
                            <th>Prix</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($prochains_voyages)): ?>
                            <tr><td colspan="4" style="text-align: center; color: #7f8c8d;">Aucun voyage programmé</td></tr>
                        <?php else: ?>
                            <?php foreach ($prochains_voyages as $voy): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($voy['depart']) ?></strong> → <?= htmlspecialchars($voy['destination']) ?></td>
                                <td><?= date('d/m/Y', strtotime($voy['date_depart'])) ?></td>
                                <td><span class="badge badge-info"><?= htmlspecialchars($voy['immatriculation']) ?></span></td>
                                <td><strong><?= number_format($voy['prix'], 0, ',', ' ') ?> F</strong></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Boutons d'Action -->
        <div class="action-buttons">
            <a href="reservations/create.php" class="cta-button">
                <i class="fas fa-plus-circle"></i>
                Nouvelle Réservation
            </a>
            <a href="voyages/voyage_list.php" class="cta-button secondary">
                <i class="fas fa-route"></i>
                Gérer les Voyages
            </a>
             <a href="employes/list.php" class="cta-button secondary">
                <i class="fas fa-route"></i>
                Gérer les employes
            </a>
             <a href="colis/list.php" class="cta-button secondary">
                <i class="fas fa-route"></i>
                Gérer les colis
            </a>
            <a href="localisation/map.php" class="cta-button" style="background: linear-gradient(135deg, #9b59b6, #8e44ad);">
    <i class="fas fa-map-marked-alt"></i>
    Comment nous trouver ?
</a>
        </div>
        
    </div>
    
    <!-- Footer -->
    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3><i class="fas fa-bus"></i> Blue Bird</h3>
                <p>Votre partenaire de confiance pour tous vos déplacements au Cameroun.</p>
                <p style="margin-top: 15px;">
                    <i class="fas fa-map-marker-alt"></i> Yaoundé, Cameroun<br>
                    <i class="fas fa-phone"></i> +237 655 96 23 84<br>
                    <i class="fas fa-envelope"></i> contact@blueblird.cm
                </p>
            </div>
            
            <div class="footer-section">
                <h3>Navigation Rapide</h3>
                <a href="bus/list.php">Gestion des Bus</a>
                <a href="voyages/voyage_list.php">Gestion des Voyages</a>
                <a href="employes/list.php">Gestion des employes</a>
                <a href="reservations/list.php">Réservations</a>
                <a href="colis/list.php">Gestion des colis</a>
                <a href="localisation/map.php">Notre Localisation</a>
            </div>
            
            <div class="footer-section">
                <h3>Horaires d'Ouverture</h3>
                <p>Lundi - Vendredi: 6h00 - 20h00</p>
                <p>Samedi: 6h00 - 18h00</p>
                <p>Dimanche: 7h00 - 15h00</p>
            </div>
            
            <div class="footer-section">
                <h3>Suivez-nous</h3>
                <p>
                    <a href="#"><i class="fab fa-facebook"></i> Facebook</a>
                    <a href="#"><i class="fab fa-twitter"></i> Twitter</a>
                    <a href="#"><i class="fab fa-instagram"></i> Instagram</a>
                    <a href="#"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                </p>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> Blue Bird Transport. Tous droits réservés. | Conçu avec ❤️ au Cameroun</p>
        </div>
    </footer>
</body>
</html>