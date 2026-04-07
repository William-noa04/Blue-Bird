<?php
session_start();
require_once '../config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = "Tous les champs sont obligatoires";
    } else {
        $sql = "SELECT * FROM utilisateurs WHERE email = ? AND statut = 'actif'";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && md5($password) === $user['mot_de_passe']) {
            $_SESSION['user_id'] = $user['id_user'];
            $_SESSION['user_name'] = $user['prenom'] . ' ' . $user['nom'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_email'] = $user['email'];
            
            if ($user['role'] === 'admin') {
                header('Location: ../index.php');
            } else {
                header('Location: ../client/dashboard.php');
            }
            exit;
        } else {
            $error = "Email ou mot de passe incorrect";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - Blue blird</title>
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
        
        /* Navigation */
        .navbar {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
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
        
        .nav-links {
            display: flex;
            gap: 15px;
        }
        
        .nav-links a {
            color: rgba(255,255,255,0.9);
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .nav-links a:hover {
            background: rgba(52, 152, 219, 0.2);
            color: white;
        }
        
        /* Conteneur principal */
        .container {
            max-width: 1400px;
            margin: 40px auto;
            padding: 0 30px;
            min-height: calc(100vh - 400px);
        }
        
        /* Login Card */
        .login-card {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            overflow: hidden;
            animation: slideIn 0.5s ease;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .login-header {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            padding: 40px;
            text-align: center;
        }
        
        .login-header i {
            font-size: 4em;
            margin-bottom: 20px;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }
        
        .login-header h2 {
            font-size: 2em;
            margin-bottom: 10px;
            border: none;
            padding: 0;
            color: white;
        }
        
        .login-header p {
            opacity: 0.95;
            font-size: 1.1em;
        }
        
        .login-body {
            padding: 40px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        .form-group label {
            display: block;
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 8px;
            font-size: 0.95em;
        }
        
        .input-wrapper {
            position: relative;
        }
        
        .input-wrapper i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #7f8c8d;
            font-size: 1.1em;
        }
        
        .form-group input {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: 2px solid #ecf0f1;
            border-radius: 10px;
            font-size: 1em;
            transition: all 0.3s ease;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            font-size: 0.9em;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #7f8c8d;
        }
        
        .remember-me input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        
        .forgot-password {
            color: #3498db;
            text-decoration: none;
            transition: color 0.3s ease;
        }
        
        .forgot-password:hover {
            color: #2980b9;
            text-decoration: underline;
        }
        
        .btn-login {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
        }
        
        .signup-link {
            text-align: center;
            margin-top: 25px;
            color: #7f8c8d;
        }
        
        .signup-link a {
            color: #3498db;
            text-decoration: none;
            font-weight: 600;
        }
        
        .signup-link a:hover {
            text-decoration: underline;
        }
        
        .alert {
            padding: 15px 20px;
            border-radius: 10px;
            margin-bottom: 25px;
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
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border-left: 4px solid #e74c3c;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            border-left: 4px solid #27ae60;
        }
        
        .test-accounts {
            margin-top: 30px;
            padding-top: 30px;
            border-top: 1px solid #ecf0f1;
            text-align: center;
            color: #7f8c8d;
        }
        
        .test-accounts strong {
            color: #2c3e50;
        }
        
        .test-accounts p {
            margin-top: 10px;
            font-size: 0.9em;
        }
        
        /* Footer */
        footer {
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white;
            margin-top: 60px;
            padding: 50px 0 30px;
        }
        
        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
            margin-bottom: 40px;
        }
        
        .footer-section h3 {
            color: #3498db;
            margin-bottom: 20px;
            font-size: 1.3em;
        }
        
        .footer-section p,
        .footer-section a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            line-height: 2;
            display: block;
        }
        
        .footer-section a:hover {
            color: #3498db;
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.2);
            padding-top: 30px;
            text-align: center;
            color: rgba(255,255,255,0.6);
            max-width: 1400px;
            margin: 0 auto;
            padding: 30px;
        }
        
        @media (max-width: 768px) {
            .nav-links {
                flex-direction: column;
                gap: 5px;
            }
            .login-card {
                margin: 20px;
            }
            .login-body {
                padding: 25px;
            }
        }
    </style>
</head>
<body>
    
    <!-- Navigation -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="../landing.php" class="logo">
                <i class="fas fa-bus-alt"></i>
                <span>Blue Bird</span>
            </a>
            <div class="nav-links">
                <a href="../landing.php"><i class="fas fa-home"></i> Accueil</a>
                <a href="register.php"><i class="fas fa-user-plus"></i> S'inscrire</a>
            </div>
        </div>
    </nav>
    
    <!-- Contenu principal -->
    <div class="container">
        
        <div class="login-card">
            
            <!-- En-tête -->
            <div class="login-header">
                <i class="fas fa-bus-alt"></i>
                <h2>Connexion</h2>
                <p>Accédez à votre espace Blue Bird</p>
            </div>
            
            <!-- Corps -->
            <div class="login-body">
                
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <span><?= htmlspecialchars($error) ?></span>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['registered'])): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span>Compte créé avec succès ! Vous pouvez maintenant vous connecter.</span>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['logout'])): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <span>Vous avez été déconnecté avec succès.</span>
                    </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    
                    <div class="form-group">
                        <label>Adresse Email</label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope"></i>
                            <input type="email" name="email" placeholder="votre@email.com" required 
                                   value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label>Mot de Passe</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock"></i>
                            <input type="password" name="password" placeholder="••••••••" required>
                        </div>
                    </div>
                    
                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox" name="remember">
                            <span>Se souvenir de moi</span>
                        </label>
                        <a href="#" class="forgot-password">Mot de passe oublié ?</a>
                    </div>
                    
                    <button type="submit" class="btn-login">
                        <i class="fas fa-sign-in-alt"></i> Se Connecter
                    </button>
                    
                    <div class="signup-link">
                        Pas encore de compte ? 
                        <a href="register.php">Créer un compte</a>
                    </div>
                    
                </form>
                
                <div class="test-accounts">
                    <p><strong>Comptes de test :</strong></p>
                    <p>
                        <strong>Admin:</strong> admin@blueblird.cm / admin123<br>
                        <strong>Client:</strong> client@test.cm / client123
                    </p>
                </div>
            </div>
            
        </div>
        
    </div>
    
    <!-- Footer -->
    <footer>
        <div class="footer-content">
            
            <div class="footer-section">
                <h3><i class="fas fa-bus"></i> Blue Bird Transport</h3>
                <p>Votre partenaire de confiance pour tous vos déplacements au Cameroun. Confort, sécurité et ponctualité garantis.</p>
                <div style="margin-top: 20px;">
                    <a href="https://web.facebook.com/people/BLUEblird-EXPRESS/100083408990865/" target="_blank" style="display: inline-block; margin-right: 15px; color: #3498db; font-size: 1.5em;">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="https://www.instagram.com/blueblirdgroup/" target="_blank" style="display: inline-block; margin-right: 15px; color: #3498db; font-size: 1.5em;">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#" style="display: inline-block; margin-right: 15px; color: #3498db; font-size: 1.5em;">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                </div>
            </div>
            
            <div class="footer-section">
                <h3><i class="fas fa-link"></i> Liens Rapides</h3>
                <a href="../landing.php">Accueil</a>
                <a href="login.php">Se Connecter</a>
                <a href="register.php">Créer un Compte</a>
            </div>
            
            <div class="footer-section">
                <h3><i class="fas fa-phone"></i> Contact</h3>
                <p><i class="fas fa-map-marker-alt"></i> Yaoundé, Cameroun</p>
                <p><i class="fas fa-phone"></i> +237 655 96 23 84</p>
                <p><i class="fas fa-envelope"></i> contact@blueblird.cm</p>
            </div>
            
            <div class="footer-section">
                <h3><i class="fas fa-clock"></i> Horaires</h3>
                <p><strong>Lundi - Vendredi</strong><br>6h00 - 20h00</p>
                <p><strong>Samedi</strong><br>6h00 - 18h00</p>
                <p><strong>Dimanche</strong><br>7h00 - 15h00</p>
            </div>
            
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <strong>Blue blird Transport</strong>. Tous droits réservés.</p>
            <p>Conçu avec <i class="fas fa-heart" style="color: #e74c3c;"></i> au Cameroun</p>
        </div>
    </footer>
    
</body>
</html>