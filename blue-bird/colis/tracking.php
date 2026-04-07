<?php
session_start();
require_once '../auth/check_auth.php';
requireAdmin();

require_once '../config/db.php';

$colis = null;
$error = '';

if (isset($_GET['numero']) && !empty($_GET['numero'])) {
    $numero_suivi = trim($_GET['numero']);
    
    $sql = "SELECT c.*, v.depart, v.destination, v.date_depart, b.immatriculation 
            FROM colis c
            LEFT JOIN voyages v ON c.id_voyage = v.id_voyage
            LEFT JOIN bus b ON v.id_bus = b.id_bus
            WHERE c.numero_suivi = ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$numero_suivi]);
    $colis = $stmt->fetch();
    
    if (!$colis) {
        $error = "Aucun colis trouvé avec ce numéro de suivi";
    }
}
?>

<?php include '../templates/header.php'; ?>

<h2><i class="fas fa-search-location"></i> Suivi de Colis</h2>

<style>
    .tracking-form {
        max-width: 600px;
        margin: 0 auto 40px;
        background: white;
        padding: 40px;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
    }
    
    .tracking-input {
        display: flex;
        gap: 15px;
    }
    
    .tracking-input input {
        flex: 1;
        padding: 15px 20px;
        border: 2px solid #ecf0f1;
        border-radius: 10px;
        font-size: 1.1em;
        text-transform: uppercase;
        letter-spacing: 1px;
    }
    
    .tracking-input button {
        padding: 15px 40px;
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .tracking-input button:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
    }
    
    .tracking-result {
        max-width: 800px;
        margin: 0 auto;
        background: white;
        border-radius: 15px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    
    .tracking-header {
        background: linear-gradient(135deg, #667eea, #764ba2);
        color: white;
        padding: 30px;
        text-align: center;
    }
    
    .tracking-number {
        font-size: 2em;
        font-weight: bold;
        letter-spacing: 2px;
        margin-bottom: 10px;
    }
    
    .tracking-status {
        display: inline-block;
        padding: 10px 25px;
        background: rgba(255,255,255,0.2);
        border-radius: 50px;
        font-size: 1.1em;
    }
    
    .tracking-body {
        padding: 40px;
    }
    
    .info-section {
        margin-bottom: 30px;
        padding-bottom: 30px;
        border-bottom: 2px solid #ecf0f1;
    }
    
    .info-section:last-child {
        border-bottom: none;
    }
    
    .info-section h3 {
        color: #2c3e50;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .info-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }
    
    .info-item {
        background: #f8f9fa;
        padding: 15px;
        border-radius: 8px;
    }
    
    .info-label {
        color: #7f8c8d;
        font-size: 0.9em;
        margin-bottom: 5px;
    }
    
    .info-value {
        color: #2c3e50;
        font-weight: bold;
        font-size: 1.1em;
    }
    
    .timeline {
        position: relative;
        padding-left: 40px;
    }
    
    .timeline::before {
        content: '';
        position: absolute;
        left: 15px;
        top: 0;
        bottom: 0;
        width: 3px;
        background: linear-gradient(to bottom, #3498db, #27ae60);
    }
    
    .timeline-item {
        position: relative;
        padding: 15px 0;
    }
    
    .timeline-item::before {
        content: '';
        position: absolute;
        left: -32px;
        top: 20px;
        width: 15px;
        height: 15px;
        border-radius: 50%;
        background: #3498db;
        border: 3px solid white;
        box-shadow: 0 0 0 3px #3498db;
    }
    
    .timeline-item.active::before {
        background: #27ae60;
        box-shadow: 0 0 0 3px #27ae60;
        animation: pulse 2s infinite;
    }
    
    @keyframes pulse {
        0%, 100% { box-shadow: 0 0 0 3px #27ae60; }
        50% { box-shadow: 0 0 0 8px rgba(39, 174, 96, 0.3); }
    }
</style>

<!-- Formulaire de recherche -->
<div class="tracking-form">
    <h3 style="text-align: center; color: #2c3e50; margin-bottom: 20px;">
        Entrez votre numéro de suivi
    </h3>
    <form method="GET" class="tracking-input">
        <input type="text" name="numero" placeholder="Ex: BB20250116ABC123" required
               value="<?= htmlspecialchars($_GET['numero'] ?? '') ?>">
        <button type="submit">
            <i class="fas fa-search"></i> Rechercher
        </button>
    </form>
</div>

<?php if ($error): ?>
    <div style="max-width: 600px; margin: 0 auto;">
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i> <?= htmlspecialchars($error) ?>
        </div>
    </div>
<?php endif; ?>

<?php if ($colis): ?>
    <div class="tracking-result">
        
        <!-- En-tête -->
        <div class="tracking-header">
            <div class="tracking-number"><?= htmlspecialchars($colis['numero_suivi']) ?></div>
            <div class="tracking-status">
                <?php
                $status_labels = [
                    'en_attente' => '⏳ En Attente',
                    'en_transit' => '🚚 En Transit',
                    'livre' => '✅ Livré',
                    'annule' => '❌ Annulé'
                ];
                echo $status_labels[$colis['statut']] ?? $colis['statut'];
                ?>
            </div>
        </div>
        
        <!-- Corps -->
        <div class="tracking-body">
            
            <!-- Informations Expéditeur/Destinataire -->
            <div class="info-section">
                <h3><i class="fas fa-users"></i> Expéditeur & Destinataire</h3>
                <div class="info-grid">
                    <div>
                        <div class="info-item">
                            <div class="info-label">Expéditeur</div>
                            <div class="info-value"><?= htmlspecialchars($colis['expediteur_nom']) ?></div>
                            <div style="margin-top: 5px; color: #7f8c8d;">
                                <i class="fas fa-phone"></i> <?= htmlspecialchars($colis['expediteur_tel']) ?>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="info-item">
                            <div class="info-label">Destinataire</div>
                            <div class="info-value"><?= htmlspecialchars($colis['destinataire_nom']) ?></div>
                            <div style="margin-top: 5px; color: #7f8c8d;">
                                <i class="fas fa-phone"></i> <?= htmlspecialchars($colis['destinataire_tel']) ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Informations Voyage -->
            <div class="info-section">
                <h3><i class="fas fa-route"></i> Informations de Transport</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Trajet</div>
                        <div class="info-value">
                            <?= htmlspecialchars($colis['depart']) ?> → <?= htmlspecialchars($colis['destination']) ?>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Date de Départ</div>
                        <div class="info-value"><?= date('d/m/Y', strtotime($colis['date_depart'])) ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Bus</div>
                        <div class="info-value"><?= htmlspecialchars($colis['immatriculation']) ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Détails Colis -->
            <div class="info-section">
                <h3><i class="fas fa-box"></i> Détails du Colis</h3>
                <div class="info-grid">
                    <div class="info-item">
                        <div class="info-label">Description</div>
                        <div class="info-value"><?= htmlspecialchars($colis['description'] ?: '-') ?></div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Poids</div>
                        <div class="info-value">
                            <?= $colis['poids'] ? number_format($colis['poids'], 1) . ' kg' : '-' ?>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Prix</div>
                        <div class="info-value"><?= number_format($colis['prix'], 0, ',', ' ') ?> FCFA</div>
                    </div>
                    <div class="info-item">
                        <div class="info-label">Date d'Envoi</div>
                        <div class="info-value"><?= date('d/m/Y H:i', strtotime($colis['date_envoi'])) ?></div>
                    </div>
                </div>
            </div>
            
            <!-- Timeline -->
            <div class="info-section">
                <h3><i class="fas fa-history"></i> Historique du Colis</h3>
                <div class="timeline">
                    <div class="timeline-item <?= $colis['statut'] === 'en_attente' ? 'active' : '' ?>">
                        <strong>Colis Enregistré</strong><br>
                        <small style="color: #7f8c8d;"><?= date('d/m/Y H:i', strtotime($colis['date_envoi'])) ?></small>
                    </div>
                    
                    <?php if ($colis['statut'] !== 'en_attente'): ?>
                    <div class="timeline-item <?= $colis['statut'] === 'en_transit' ? 'active' : '' ?>">
                        <strong>En Transit</strong><br>
                        <small style="color: #7f8c8d;">Le colis est en cours de transport</small>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($colis['statut'] === 'livre'): ?>
                    <div class="timeline-item active">
                        <strong>Livré</strong><br>
                        <small style="color: #7f8c8d;">
                            <?= $colis['date_livraison'] ? date('d/m/Y H:i', strtotime($colis['date_livraison'])) : 'Date non disponible' ?>
                        </small>
                    </div>
                    <?php endif; ?>
                    
                    <?php if ($colis['statut'] === 'annule'): ?>
                    <div class="timeline-item" style="color: #e74c3c;">
                        <strong>Annulé</strong><br>
                        <small>Le colis a été annulé</small>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
        </div>
        
    </div>
<?php endif; ?>

<?php include '../templates/footer.php'; ?>