<?php
session_start();
require_once '../auth/check_auth.php';
requireAdmin();

require_once '../config/db.php';

$error = '';

// Récupérer les voyages disponibles
$voyages_sql = "SELECT v.*, b.immatriculation 
                FROM voyages v
                LEFT JOIN bus b ON v.id_bus = b.id_bus
                WHERE v.date_depart >= CURDATE()
                ORDER BY v.date_depart ASC";
$voyages = $pdo->query($voyages_sql)->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id_voyage = $_POST['id_voyage'];
    $expediteur_nom = trim($_POST['expediteur_nom']);
    $expediteur_tel = trim($_POST['expediteur_tel']);
    $destinataire_nom = trim($_POST['destinataire_nom']);
    $destinataire_tel = trim($_POST['destinataire_tel']);
    $description = trim($_POST['description']);
    $poids = floatval($_POST['poids']);
    $prix = floatval($_POST['prix']);
    
    if (empty($id_voyage) || empty($expediteur_nom) || empty($expediteur_tel) || 
        empty($destinataire_nom) || empty($destinataire_tel) || empty($prix)) {
        $error = "Tous les champs obligatoires doivent être remplis";
    } else {
        // Générer un numéro de suivi unique
        $numero_suivi = 'BB' . date('Ymd') . strtoupper(substr(md5(uniqid()), 0, 6));
        
        $sql = "INSERT INTO colis (numero_suivi, id_voyage, expediteur_nom, expediteur_tel, 
                destinataire_nom, destinataire_tel, description, poids, prix, statut) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'en_attente')";
        
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$numero_suivi, $id_voyage, $expediteur_nom, $expediteur_tel,
                           $destinataire_nom, $destinataire_tel, $description, $poids, $prix]);
            
            header('Location: list.php?success=1&tracking=' . $numero_suivi);
            exit;
        } catch (PDOException $e) {
            $error = "Erreur : " . $e->getMessage();
        }
    }
}
?>

<?php include '../templates/header.php'; ?>

<h2><i class="fas fa-box"></i> Enregistrer un Nouveau Colis</h2>

<?php if ($error): ?>
    <div class="alert alert-error">
        <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form method="POST" style="max-width: 900px;">
    
    <fieldset style="border: 2px solid #3498db;">
        <legend style="color: #3498db;"><i class="fas fa-user"></i> Informations Expéditeur</legend>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div>
                <label>Nom de l'Expéditeur <span style="color: #e74c3c;">*</span></label>
                <input type="text" name="expediteur_nom" required 
                       value="<?= htmlspecialchars($_POST['expediteur_nom'] ?? '') ?>">
            </div>
            <div>
                <label>Téléphone de l'Expéditeur <span style="color: #e74c3c;">*</span></label>
                <input type="tel" name="expediteur_tel" required placeholder="+237 6XX XX XX XX"
                       value="<?= htmlspecialchars($_POST['expediteur_tel'] ?? '') ?>">
            </div>
        </div>
    </fieldset>
    
    <fieldset style="border: 2px solid #27ae60; margin-top: 25px;">
        <legend style="color: #27ae60;"><i class="fas fa-user-check"></i> Informations Destinataire</legend>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div>
                <label>Nom du Destinataire <span style="color: #e74c3c;">*</span></label>
                <input type="text" name="destinataire_nom" required 
                       value="<?= htmlspecialchars($_POST['destinataire_nom'] ?? '') ?>">
            </div>
            <div>
                <label>Téléphone du Destinataire <span style="color: #e74c3c;">*</span></label>
                <input type="tel" name="destinataire_tel" required placeholder="+237 6XX XX XX XX"
                       value="<?= htmlspecialchars($_POST['destinataire_tel'] ?? '') ?>">
            </div>
        </div>
    </fieldset>
    
    <fieldset style="border: 2px solid #f39c12; margin-top: 25px;">
        <legend style="color: #f39c12;"><i class="fas fa-box-open"></i> Détails du Colis</legend>
        
        <div style="margin-bottom: 20px;">
            <label>Voyage Associé <span style="color: #e74c3c;">*</span></label>
            <select name="id_voyage" required style="width: 100%;">
                <option value="">-- Sélectionnez un voyage --</option>
                <?php foreach ($voyages as $v): ?>
                    <option value="<?= $v['id_voyage'] ?>">
                        <?= htmlspecialchars($v['depart']) ?> → <?= htmlspecialchars($v['destination']) ?> 
                        | <?= date('d/m/Y', strtotime($v['date_depart'])) ?> 
                        | Bus: <?= htmlspecialchars($v['immatriculation']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        
        <div style="margin-bottom: 20px;">
            <label>Description du Colis</label>
            <textarea name="description" rows="3" style="width: 100%; padding: 12px; border: 2px solid #ecf0f1; border-radius: 8px; font-family: inherit;"
                      placeholder="Ex: Vêtements, documents, appareils électroniques..."><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
            <div>
                <label>Poids (kg)</label>
                <input type="number" name="poids" step="0.1" min="0" 
                       value="<?= htmlspecialchars($_POST['poids'] ?? '') ?>" 
                       placeholder="Ex: 5.5">
            </div>
            <div>
                <label>Prix (FCFA) <span style="color: #e74c3c;">*</span></label>
                <input type="number" name="prix" min="0" step="100" required 
                       value="<?= htmlspecialchars($_POST['prix'] ?? '2000') ?>">
            </div>
        </div>
    </fieldset>
    
    <div style="background: #fff3cd; border-left: 4px solid #f39c12; padding: 15px; margin-top: 25px; border-radius: 8px;">
        <p style="margin: 0; color: #856404;">
            <i class="fas fa-info-circle"></i> 
            <strong>Note :</strong> Un numéro de suivi unique sera généré automatiquement pour ce colis.
        </p>
    </div>
    
    <div style="display: flex; gap: 15px; margin-top: 30px;">
        <button type="submit" class="btn btn-success" style="flex: 1;">
            <i class="fas fa-save"></i> Enregistrer le Colis
        </button>
        <a href="list.php" class="btn btn-secondary" style="flex: 1; text-align: center;">
            <i class="fas fa-times"></i> Annuler
        </a>
    </div>
    
</form>

<?php include '../templates/footer.php'; ?>