<?php
session_start();
require_once '../auth/check_auth.php';
requireAdmin();

require_once '../config/db.php';

$id = $_GET['id'] ?? null;
$error = '';

if (!$id) {
    header('Location: list.php');
    exit;
}

// Récupérer l'employé
$stmt = $pdo->prepare("SELECT * FROM employes WHERE id_employe = ?");
$stmt->execute([$id]);
$employe = $stmt->fetch();

if (!$employe) {
    header('Location: list.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $telephone = trim($_POST['telephone']);
    $email = trim($_POST['email']);
    $poste = trim($_POST['poste']);
    $salaire = floatval($_POST['salaire']);
    $date_embauche = $_POST['date_embauche'];
    $statut = $_POST['statut'];
    
    if (empty($nom) || empty($prenom) || empty($telephone) || empty($poste)) {
        $error = "Tous les champs obligatoires doivent être remplis";
    } else {
        $sql = "UPDATE employes SET nom = ?, prenom = ?, telephone = ?, email = ?, 
                poste = ?, salaire = ?, date_embauche = ?, statut = ? 
                WHERE id_employe = ?";
        
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$nom, $prenom, $telephone, $email, $poste, $salaire, $date_embauche, $statut, $id]);
            
            header('Location: list.php?updated=1');
            exit;
        } catch (PDOException $e) {
            $error = "Erreur : " . $e->getMessage();
        }
    }
}
?>

<?php include '../templates/header.php'; ?>

<h2><i class="fas fa-user-edit"></i> Modifier l'Employé</h2>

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
                <input type="text" name="prenom" required value="<?= htmlspecialchars($employe['prenom']) ?>">
            </div>
            <div>
                <label>Nom <span style="color: #e74c3c;">*</span></label>
                <input type="text" name="nom" required value="<?= htmlspecialchars($employe['nom']) ?>">
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div>
                <label>Téléphone <span style="color: #e74c3c;">*</span></label>
                <input type="tel" name="telephone" required value="<?= htmlspecialchars($employe['telephone']) ?>">
            </div>
            <div>
                <label>Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($employe['email']) ?>">
            </div>
        </div>
    </fieldset>
    
    <fieldset style="border: 2px solid #27ae60; margin-top: 25px;">
        <legend style="color: #27ae60;"><i class="fas fa-briefcase"></i> Informations Professionnelles</legend>
        
        <div style="margin-bottom: 20px;">
            <label>Poste <span style="color: #e74c3c;">*</span></label>
            <select name="poste" required>
                <option value="">-- Sélectionnez un poste --</option>
                <?php 
                $postes = ['Chauffeur', 'Contrôleur', 'Caissier', 'Agent Commercial', 'Mécanicien', 'Responsable Station', 'Gestionnaire', 'Directeur'];
                foreach ($postes as $p): ?>
                    <option value="<?= $p ?>" <?= $employe['poste'] === $p ? 'selected' : '' ?>>
                        <?= $p ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 20px;">
            <div>
                <label>Salaire (FCFA)</label>
                <input type="number" name="salaire" min="0" step="1000" 
                       value="<?= htmlspecialchars($employe['salaire']) ?>">
            </div>
            <div>
                <label>Date d'Embauche</label>
                <input type="date" name="date_embauche" value="<?= $employe['date_embauche'] ?>">
            </div>
            <div>
                <label>Statut</label>
                <select name="statut">
                    <option value="actif" <?= $employe['statut'] === 'actif' ? 'selected' : '' ?>>Actif</option>
                    <option value="conge" <?= $employe['statut'] === 'conge' ? 'selected' : '' ?>>En Congé</option>
                    <option value="suspendu" <?= $employe['statut'] === 'suspendu' ? 'selected' : '' ?>>Suspendu</option>
                </select>
            </div>
        </div>
    </fieldset>
    
    <div style="display: flex; gap: 15px; margin-top: 30px;">
        <button type="submit" class="btn btn-success" style="flex: 1;">
            <i class="fas fa-save"></i> Enregistrer les Modifications
        </button>
        <a href="list.php" class="btn btn-secondary" style="flex: 1; text-align: center;">
            <i class="fas fa-times"></i> Annuler
        </a>
    </div>
    
</form>

<?php include '../templates/footer.php'; ?>