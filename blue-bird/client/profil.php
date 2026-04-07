<?php
session_start();
require_once '../auth/check_auth.php';
requireClient();

require_once '../config/db.php';

$user_id = $_SESSION['user_id'];
$success = '';
$error = '';

// Récupérer les infos utilisateur
$stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id_user = ?");
$stmt->execute([$user_id]);
$user_data = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $telephone = trim($_POST['telephone']);
    $email = trim($_POST['email']);
    
    // Mise à jour mot de passe si fourni
    $password_update = '';
    if (!empty($_POST['new_password'])) {
        if ($_POST['new_password'] === $_POST['confirm_password']) {
            $password_update = ', mot_de_passe = MD5(?)';
        } else {
            $error = "Les mots de passe ne correspondent pas";
        }
    }
    
    if (empty($error)) {
        $sql = "UPDATE utilisateurs SET nom = ?, prenom = ?, telephone = ?, email = ?" . $password_update . " WHERE id_user = ?";
        
        try {
            $stmt = $pdo->prepare($sql);
            $params = [$nom, $prenom, $telephone, $email];
            if (!empty($_POST['new_password'])) {
                $params[] = $_POST['new_password'];
            }
            $params[] = $user_id;
            
            $stmt->execute($params);
            
            // Mettre à jour la session
            $_SESSION['user_name'] = $prenom . ' ' . $nom;
            $_SESSION['user_email'] = $email;
            
            $success = "Profil mis à jour avec succès !";
            
            // Recharger les données
            $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE id_user = ?");
            $stmt->execute([$user_id]);
            $user_data = $stmt->fetch();
        } catch (PDOException $e) {
            $error = "Erreur : " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon Profil - Blue blird</title>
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
        
        .btn-logout {
            padding: 10px 20px;
            background: rgba(255,255,255,0.2);
            border: 2px solid white;
            color: white;
            text-decoration: none;
            border-radius: 50px;
            transition: all 0.3s ease;
        }
        
        .btn-logout:hover { background: white; color: #3498db; }
        
        .container {
            max-width: 800px;
            margin: 40px auto;
            padding: 0 30px;
        }
        
        .profile-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        
        .profile-header {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 40px;
            text-align: center;
        }
        
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            border: 5px solid white;
            font-size: 3em;
        }
        
        .profile-body {
            padding: 40px;
        }
        
        .form-group {
            margin-bottom: 25px;
        }
        
        label {
            display: block;
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #ecf0f1;
            border-radius: 8px;
            font-size: 1em;
            transition: all 0.3s ease;
        }
        
        input:focus {
            outline: none;
            border-color: #3498db;
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
        }
        
        .btn {
            padding: 12px 30px;
            border: none;
            border-radius: 8px;
            font-size: 1em;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }
        
        .btn-secondary {
            background: #95a5a6;
            color: white;
            text-align: center;
        }
        
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-success {
            background: #d1e7dd;
            color: #0f5132;
            border-left: 4px solid #27ae60;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #842029;
            border-left: 4px solid #e74c3c;
        }
        
        fieldset {
            border: 2px solid #ecf0f1;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
        }
        
        legend {
            padding: 0 15px;
            font-weight: bold;
            color: #2c3e50;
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
            <a href="../auth/logout.php" class="btn-logout">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
    </header>
    
    <!-- Contenu -->
    <div class="container">
        
        <div class="profile-card">
            
            <!-- En-tête du profil -->
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <h2><?= htmlspecialchars($user_data['prenom'] . ' ' . $user_data['nom']) ?></h2>
                <p><?= htmlspecialchars($user_data['email']) ?></p>
            </div>
            
            <!-- Corps du profil -->
            <div class="profile-body">
                
                <h3 style="color: #2c3e50; margin-bottom: 20px;">
                    <i class="fas fa-user-edit"></i> Modifier Mon Profil
                </h3>
                
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle"></i>
                        <?= htmlspecialchars($success) ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($error): ?>
                    <div class="alert alert-error">
                        <i class="fas fa-exclamation-circle"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>
                
                <form method="POST">
                    
                    <fieldset>
                        <legend><i class="fas fa-user"></i> Informations Personnelles</legend>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                            <div class="form-group">
                                <label>Prénom</label>
                                <input type="text" name="prenom" required 
                                       value="<?= htmlspecialchars($user_data['prenom']) ?>">
                            </div>
                            
                            <div class="form-group">
                                <label>Nom</label>
                                <input type="text" name="nom" required 
                                       value="<?= htmlspecialchars($user_data['nom']) ?>">
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label>Email</label>
                            <input type="email" name="email" required 
                                   value="<?= htmlspecialchars($user_data['email']) ?>">
                        </div>
                        
                        <div class="form-group">
                            <label>Téléphone</label>
                            <input type="tel" name="telephone" 
                                   value="<?= htmlspecialchars($user_data['telephone'] ?? '') ?>"
                                   placeholder="+237 6XX XX XX XX">
                        </div>
                    </fieldset>
                    
                    <fieldset style="border-color: #f39c12;">
                        <legend style="color: #f39c12;"><i class="fas fa-lock"></i> Changer le Mot de Passe</legend>
                        
                        <div class="form-group">
                            <label>Nouveau Mot de Passe</label>
                            <input type="password" name="new_password" 
                                   placeholder="Laisser vide pour ne pas changer">
                        </div>
                        
                        <div class="form-group">
                            <label>Confirmer le Mot de Passe</label>
                            <input type="password" name="confirm_password" 
                                   placeholder="Confirmer le nouveau mot de passe">
                        </div>
                        
                        <div style="background: #fff3cd; padding: 12px; border-radius: 6px; border-left: 4px solid #f39c12; color: #856404;">
                            <i class="fas fa-info-circle"></i>
                            <small>Laissez ces champs vides si vous ne souhaitez pas changer votre mot de passe</small>
                        </div>
                    </fieldset>
                    
                    <div style="display: flex; gap: 15px;">
                        <button type="submit" class="btn btn-primary" style="flex: 1;">
                            <i class="fas fa-save"></i> Enregistrer les Modifications
                        </button>
                        <a href="dashboard.php" class="btn btn-secondary" style="flex: 1;">
                            <i class="fas fa-times"></i> Annuler
                        </a>
                    </div>
                    
                </form>
                
            </div>
            
        </div>
        
    </div>
    
</body>
</html>