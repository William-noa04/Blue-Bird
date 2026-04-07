<?php
// Démarrer la session si elle n'est pas déjà démarrée
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Vérifier si l'utilisateur est connecté
$is_logged_in = isset($_SESSION['user_id']);
$user_role = $_SESSION['user_role'] ?? null;
$user_name = $_SESSION['user_name'] ?? 'Utilisateur';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue Blird - Administration</title>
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
            line-height: 1.6;
        }
        
        /* Navigation professionnelle */
        .navbar {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .nav-container {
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
            padding: 20px 0;
            color: white;
            font-size: 1.5em;
            font-weight: bold;
            text-decoration: none;
        }
        
        .logo i {
            color: #3498db;
            font-size: 1.3em;
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        .nav-menu {
            display: flex;
            list-style: none;
            gap: 5px;
            align-items: center;
        }
        
        .nav-menu a {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 20px;
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
            position: relative;
        }
        
        .nav-menu a::before {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            width: 0;
            height: 3px;
            background: #3498db;
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        
        .nav-menu a:hover {
            background: rgba(52, 152, 219, 0.2);
            color: white;
        }
        
        .nav-menu a:hover::before {
            width: 80%;
        }
        
        .nav-menu a.active {
            background: rgba(52, 152, 219, 0.3);
            color: white;
        }
        
        .nav-user {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 8px 15px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50px;
            color: white;
        }
        
        .nav-user i {
            font-size: 1.2em;
        }
        
        .nav-user-name {
            font-size: 0.9em;
            font-weight: 500;
        }
        
        .btn-logout {
            padding: 8px 18px;
            background: rgba(231, 76, 60, 0.2);
            color: white;
            border: 2px solid rgba(231, 76, 60, 0.5);
            border-radius: 50px;
            text-decoration: none;
            font-size: 0.9em;
            font-weight: 600;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .btn-logout:hover {
            background: #e74c3c;
            border-color: #e74c3c;
            transform: scale(1.05);
        }
        
        /* Container principal */
        .container {
            max-width: 1400px;
            margin: 30px auto;
            padding: 0 30px;
        }
        
        .content-wrapper {
            background: white;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.08);
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        /* Titres */
        h2 {
            color: #2c3e50;
            margin-bottom: 25px;
            font-size: 2em;
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 15px;
            border-bottom: 3px solid #3498db;
        }
        
        h2 i {
            color: #3498db;
        }
        
        h3 {
            color: #34495e;
            margin: 25px 0 15px;
            font-size: 1.3em;
        }
        
        /* Boutons */
        .btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 25px;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 1em;
            box-shadow: 0 4px 12px rgba(52, 152, 219, 0.3);
        }
        
        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
        }
        
        .btn-success {
            background: linear-gradient(135deg, #27ae60, #229954);
            box-shadow: 0 4px 12px rgba(39, 174, 96, 0.3);
        }
        
        .btn-success:hover {
            box-shadow: 0 6px 20px rgba(39, 174, 96, 0.4);
        }
        
        .btn-danger {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            box-shadow: 0 4px 12px rgba(231, 76, 60, 0.3);
        }
        
        .btn-danger:hover {
            box-shadow: 0 6px 20px rgba(231, 76, 60, 0.4);
        }
        
        .btn-secondary {
            background: linear-gradient(135deg, #95a5a6, #7f8c8d);
            box-shadow: 0 4px 12px rgba(149, 165, 166, 0.3);
        }
        
        /* Tables modernes */
        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0 10px;
            margin-top: 20px;
        }
        
        thead th {
            background: linear-gradient(135deg, #34495e, #2c3e50);
            color: white;
            padding: 15px;
            text-align: left;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            font-size: 0.9em;
        }
        
        thead th:first-child {
            border-radius: 10px 0 0 10px;
        }
        
        thead th:last-child {
            border-radius: 0 10px 10px 0;
        }
        
        tbody tr {
            background: white;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
            transition: all 0.3s ease;
        }
        
        tbody tr:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        
        tbody td {
            padding: 18px 15px;
            border-top: 1px solid #ecf0f1;
            border-bottom: 1px solid #ecf0f1;
        }
        
        tbody td:first-child {
            border-left: 4px solid #3498db;
            border-radius: 8px 0 0 8px;
            font-weight: 600;
            color: #2c3e50;
        }
        
        tbody td:last-child {
            border-right: 1px solid #ecf0f1;
            border-radius: 0 8px 8px 0;
        }
        
        tbody td a {
            color: #3498db;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        tbody td a:hover {
            color: #2980b9;
            text-decoration: underline;
        }
        
        /* Formulaires */
        form {
            max-width: 900px;
        }
        
        fieldset {
            border: 2px solid #ecf0f1;
            padding: 25px;
            margin-bottom: 25px;
            border-radius: 10px;
            background: #f8f9fa;
        }
        
        legend {
            padding: 0 15px;
            font-weight: bold;
            color: #2c3e50;
            font-size: 1.1em;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #34495e;
        }
        
        input[type="text"],
        input[type="email"],
        input[type="tel"],
        input[type="number"],
        input[type="date"],
        input[type="time"],
        input[type="password"],
        textarea,
        select {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s ease;
            font-family: inherit;
        }
        
        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        /* Messages d'alerte */
        .alert {
            padding: 15px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
            animation: slideDown 0.3s ease;
        }
        
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #27ae60;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #e74c3c;
        }
        
        .alert-info {
            background: #d1ecf1;
            color: #0c5460;
            border-left: 4px solid #3498db;
        }
        
        .alert-warning {
            background: #fff3cd;
            color: #856404;
            border-left: 4px solid #f39c12;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
            }
            
            .container {
                padding: 0 15px;
            }
            
            .content-wrapper {
                padding: 20px;
            }
            
            table {
                font-size: 0.9em;
            }
            
            h2 {
                font-size: 1.5em;
            }
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="/blue-blird/index.php" class="logo">
                <i class="fas fa-bus-alt"></i>
                <span>Blue Bird</span>
            </a>
            <ul class="nav-menu">
                <li><a href="../index.php"><i class="fas fa-home"></i> Accueil</a></li>
                <li><a href="../bus/list.php"><i class="fas fa-bus"></i> Bus</a></li>
                <li><a href="../voyages/voyage_list.php"><i class="fas fa-route"></i> Voyages</a></li>
                <li><a href="../reservations/list.php"><i class="fas fa-ticket-alt"></i> Réservations</a></li>
                <li><a href="../employes/list.php"><i class="fas fa-users"></i> Employés</a></li>
                <li><a href="../colis/list.php"><i class="fas fa-box"></i> Colis</a></li>
                <li><a href="../localisation/map.php"><i class="fas fa-map-marker-alt"></i> Localisation</a></li>
                
                <?php if ($is_logged_in): ?>
                <li class="nav-user">
                    <i class="fas fa-user-circle"></i>
                    <span class="nav-user-name"><?= htmlspecialchars($user_name) ?></span>
                </li>
                <li>
                    <a href="../auth/login.php" class="btn-logout">
                        <i class="fas fa-sign-out-alt"></i>
                        Déconnexion
                    </a>
                </li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    
    <div class="container">
        <div class="content-wrapper">