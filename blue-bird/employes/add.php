<?php
session_start();
require_once '../auth/check_auth.php';
requireAdmin();

require_once '../config/db.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $telephone = trim($_POST['telephone']);
    $email = trim($_POST['email']);
    $poste = trim($_POST['poste']);
    $salaire = floatval($_POST['salaire']);
    $date_embauche = $_POST['date_embauche'];
    $statut = $_POST['statut'];
    
    if (empty($nom) || empty($prenom) || empty($telephone) || empty($poste) || empty($date_embauche)) {
        $error = "Tous les champs obligatoires doivent être remplis";
    } else {
        $sql = "INSERT INTO employes (nom, prenom, telephone, email, poste, salaire, date_embauche, statut) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nom, $prenom, $telephone, $email, $poste, $salaire, $date_embauche, $statut]);
            
            header('Location: list.php?success=1');
            exit;
        } catch (PDOException $e) {
            $error = "Erreur : " . $e->getMessage();
        }
    }
}
?>

<?php include '../templates/header.php'; ?>

<h2><i class="fas fa-user-plus"></i> Ajouter un Employé</h2>

<?php if ($error): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form method="POST" style="max-width: 800px;">
    
    <fieldset style="border: 2px solid #3498db;">
        <legend style="color: #3498db;"><i class="fas fa-user"></i> Informations Personnelles</legend>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
            <div>
                <label>Prénom <span style="color: #e74c3c;">*</span></label>
                <input type="text" name="prenom" required value="<?= htmlspecialchars($_POST['prenom'] ?? '') ?>">
            </div>
            <div>
                <label>Nom <span style="color: #e74c3c;">*</span></label>
                <input type="text" name="nom" required value="<?= htmlspecialchars($_POST['nom'] ?? '') ?>">
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div>
                <label>Téléphone <span style="color: #e74c3c;">*</span></label>
                <input type="tel" name="telephone" required placeholder="+237 6XX XX XX XX"
                       value="<?= htmlspecialchars($_POST['telephone'] ?? '') ?>">
            </div>
            <div>
                <label>Email</label>
                <input type="email" name="email" placeholder="email@exemple.com"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
            </div>
        </div>
    </fieldset>
    
    <fieldset style="border: 2px solid #27ae60; margin-top: 25px;">
        <legend style="color: #27ae60;"><i class="fas fa-briefcase"></i> Informations Professionnelles</legend>
        
        <div style="margin-bottom: 20px;">
            <label>Poste <span style="color: #e74c3c;">*</span></label>
            <select name="poste" required>
                <option value="">-- Sélectionnez un poste --</option>
                <option value="Chauffeur">Chauffeur</option>
                <option value="Contrôleur">Contrôleur</option>
                <option value="Caissier">Caissier</option>
                <option value="Agent Commercial">Agent Commercial</option>
                <option value="Mécanicien">Mécanicien</option>
                <option value="Responsable Station">Responsable Station</option>
                <option value="Gestionnaire">Gestionnaire</option>
                <option value="Directeur">Directeur</option>
            </select>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
            <div>
                <label>Salaire (FCFA) <span style="color: #e74c3c;">*</span></label>
                <input type="number" name="salaire" min="0" step="1000" required 
                       value="<?= htmlspecialchars($_POST['salaire'] ?? '150000') ?>">
            </div>
            <div>
                <label>Date d'Embauche <span style="color: #e74c3c;">*</span></label>
                <input type="date" name="date_embauche" required 
                       value="<?= htmlspecialchars($_POST['date_embauche'] ?? date('Y-m-d')) ?>">
            </div>
            <div>
                <label>Statut</label>
                <select name="statut">
                    <option value="actif" selected>Actif</option>
                    <option value="conge">En Congé</option>
                    <option value="suspendu">Suspendu</option>
                </select>
            </div>
        </div>
    </fieldset>
    
    <div style="display: flex; gap: 15px; margin-top: 30px;">
        <button type="submit" class="btn btn-success" style="flex: 1;">
            <i class="fas fa-save"></i> Enregistrer l'Employé
        </button>
        <a href="list.php" class="btn btn-secondary" style="flex: 1; text-align: center;">
            <i class="fas fa-times"></i> Annuler
        </a>
    </div>
    
</form>

<?php include '../templates/footer.php'; ?>