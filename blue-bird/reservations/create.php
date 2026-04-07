<?php
require_once '../config/db.php';

// Récupération des voyages disponibles
$voyages_sql = "SELECT v.*, b.immatriculation, b.capacite 
                FROM voyages v
                JOIN bus b ON v.id_bus = b.id_bus
                WHERE v.date_depart >= CURDATE()
                ORDER BY v.date_depart ASC";
$voyages = $pdo->query($voyages_sql)->fetchAll();

$message = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($_POST['nom']);
    $prenom = trim($_POST['prenom']);
    $telephone = trim($_POST['telephone']);
    $email = trim($_POST['email']);
    $id_voyage = $_POST['id_voyage'];
    $nombre_places = (int)$_POST['nombre_places'];
    $type_billet = $_POST['type_billet'];
    $id_voyage_retour = $type_billet === 'aller-retour' ? ($_POST['id_voyage_retour'] ?? null) : null;
    
    // Validation
    if (empty($nom) || empty($prenom) || empty($telephone) || empty($id_voyage)) {
        $error = "Tous les champs obligatoires doivent être remplis.";
    } elseif ($nombre_places < 1) {
        $error = "Le nombre de places doit être au moins 1.";
    } elseif ($type_billet === 'aller-retour' && empty($id_voyage_retour)) {
        $error = "Veuillez sélectionner un voyage retour.";
    } else {
        // Récupérer le prix du voyage aller
        $voyage_stmt = $pdo->prepare("SELECT prix FROM voyages WHERE id_voyage = ?");
        $voyage_stmt->execute([$id_voyage]);
        $voyage = $voyage_stmt->fetch();
        
        $prix_total = $voyage['prix'] * $nombre_places;
        
        // Si aller-retour, ajouter le prix du retour
        if ($type_billet === 'aller-retour' && $id_voyage_retour) {
            $retour_stmt = $pdo->prepare("SELECT prix FROM voyages WHERE id_voyage = ?");
            $retour_stmt->execute([$id_voyage_retour]);
            $retour = $retour_stmt->fetch();
            $prix_total += $retour['prix'] * $nombre_places;
        }
        
        // Insertion de la réservation
        $sql = "INSERT INTO reservations 
                (id_voyage, id_voyage_retour, nom_client, prenom_client, telephone, email, 
                 nombre_places, type_billet, prix_total, statut)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 'confirmee')";
        
        try {
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $id_voyage,
                $id_voyage_retour,
                $nom,
                $prenom,
                $telephone,
                $email,
                $nombre_places,
                $type_billet,
                $prix_total
            ]);
            
            $id_reservation = $pdo->lastInsertId();
            
            // Récupérer les détails complets pour l'email
            $details_sql = "SELECT 
                                r.*,
                                v.depart AS voyage_depart,
                                v.destination AS voyage_destination,
                                v.date_depart AS voyage_date,
                                b.immatriculation AS bus_numero,
                                vr.depart AS retour_depart,
                                vr.destination AS retour_destination,
                                vr.date_depart AS retour_date,
                                br.immatriculation AS bus_retour_numero
                            FROM reservations r
                            LEFT JOIN voyages v ON r.id_voyage = v.id_voyage
                            LEFT JOIN bus b ON v.id_bus = b.id_bus
                            LEFT JOIN voyages vr ON r.id_voyage_retour = vr.id_voyage
                            LEFT JOIN bus br ON vr.id_bus = br.id_bus
                            WHERE r.id_reservation = ?";
            $details_stmt = $pdo->prepare($details_sql);
            $details_stmt->execute([$id_reservation]);
            $reservation_details = $details_stmt->fetch();
            
            // Envoi de l'email de confirmation
            if (!empty($email)) {
                require_once '../config/email_config.php';
                $sujet = "Confirmation de réservation #" . str_pad($id_reservation, 6, '0', STR_PAD_LEFT);
                $message = genererEmailConfirmation($reservation_details);
                
                // Essayez d'abord avec PHPMailer, sinon utilisez mail()
                $email_envoye = envoyerEmailSimple($email, $sujet, $message);
                
                // Log pour debug
                if (!$email_envoye) {
                    error_log("Échec de l'envoi de l'email à $email");
                }
            }
            
            header("Location: billet.php?id=$id_reservation");
            exit;
        } catch (PDOException $e) {
            $error = "Erreur lors de la réservation : " . $e->getMessage();
        }
    }
}
?>

<?php include '../templates/header.php'; ?>

<h2>🎫 Nouvelle Réservation</h2>

<?php if ($error): ?>
    <div style="padding: 15px; background: #e74c3c; color: white; border-radius: 5px; margin-bottom: 20px;">
        ❌ <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<form method="POST" style="max-width: 800px;">
    
    <!-- Informations Client -->
    <fieldset style="border: 2px solid #3498db; padding: 20px; margin-bottom: 20px; border-radius: 5px;">
        <legend style="color: #3498db; font-weight: bold; padding: 0 10px;">👤 Informations Client</legend>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Prénom *</label>
                <input type="text" name="prenom" required 
                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Nom *</label>
                <input type="text" name="nom" required 
                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
        </div>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Téléphone *</label>
                <input type="tel" name="telephone" required placeholder="+237 6XX XX XX XX"
                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
            <div>
                <label style="display: block; margin-bottom: 5px; font-weight: bold;">Email</label>
                <input type="email" name="email" placeholder="exemple@email.com"
                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
            </div>
        </div>
    </fieldset>
    
    <!-- Type de Billet -->
    <fieldset style="border: 2px solid #27ae60; padding: 20px; margin-bottom: 20px; border-radius: 5px;">
        <legend style="color: #27ae60; font-weight: bold; padding: 0 10px;">🎟️ Type de Billet</legend>
        
        <div style="display: flex; gap: 20px; margin-bottom: 15px;">
            <label style="cursor: pointer; padding: 10px 20px; border: 2px solid #ddd; border-radius: 5px;">
                <input type="radio" name="type_billet" value="aller-simple" checked 
                       onchange="toggleRetour(false)"> 
                <strong>Aller Simple →</strong>
            </label>
            <label style="cursor: pointer; padding: 10px 20px; border: 2px solid #ddd; border-radius: 5px;">
                <input type="radio" name="type_billet" value="aller-retour" 
                       onchange="toggleRetour(true)"> 
                <strong>Aller-Retour ⇄</strong>
            </label>
        </div>
        
        <div style="margin-bottom: 15px;">
            <label style="display: block; margin-bottom: 5px; font-weight: bold;">Nombre de places *</label>
            <input type="number" name="nombre_places" value="1" min="1" max="10" required
                   style="width: 150px; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
        </div>
    </fieldset>
    
    <!-- Voyage Aller -->
    <fieldset style="border: 2px solid #f39c12; padding: 20px; margin-bottom: 20px; border-radius: 5px;">
        <legend style="color: #f39c12; font-weight: bold; padding: 0 10px;">✈️ Voyage Aller *</legend>
        
        <select name="id_voyage" required id="voyage-aller" onchange="updatePrice()"
                style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
            <option value="">-- Sélectionnez un voyage --</option>
            <?php foreach ($voyages as $v): ?>
                <option value="<?= $v['id_voyage'] ?>" data-prix="<?= $v['prix'] ?>">
                    <?= htmlspecialchars($v['depart']) ?> → <?= htmlspecialchars($v['destination']) ?> 
                    | 📅 <?= date('d/m/Y H:i', strtotime($v['date_depart'])) ?> 
                    | 💰 <?= number_format($v['prix'], 0, ',', ' ') ?> FCFA 
                    | 🚌 <?= htmlspecialchars($v['immatriculation']) ?>
                </option>
            <?php endforeach; ?>
        </select>
    </fieldset>
    
    <!-- Voyage Retour (caché par défaut) -->
    <fieldset id="retour-section" style="border: 2px solid #9b59b6; padding: 20px; margin-bottom: 20px; border-radius: 5px; display: none;">
        <legend style="color: #9b59b6; font-weight: bold; padding: 0 10px;">🔄 Voyage Retour</legend>
        
        <select name="id_voyage_retour" id="voyage-retour" onchange="updatePrice()"
                style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 4px; font-size: 14px;">
            <option value="">-- Sélectionnez un voyage retour --</option>
            <?php foreach ($voyages as $v): ?>
                <option value="<?= $v['id_voyage'] ?>" data-prix="<?= $v['prix'] ?>">
                    <?= htmlspecialchars($v['depart']) ?> → <?= htmlspecialchars($v['destination']) ?> 
                    | 📅 <?= date('d/m/Y H:i', strtotime($v['date_depart'])) ?> 
                    | 💰 <?= number_format($v['prix'], 0, ',', ' ') ?> FCFA
                </option>
            <?php endforeach; ?>
        </select>
    </fieldset>
    
    <!-- Prix Total -->
    <div style="background: #ecf0f1; padding: 20px; border-radius: 5px; margin-bottom: 20px; text-align: center;">
        <h3 style="margin: 0; color: #2c3e50;">💰 Prix Total Estimé</h3>
        <div id="prix-total" style="font-size: 32px; font-weight: bold; color: #27ae60; margin-top: 10px;">
            0 FCFA
        </div>
    </div>
    
    <!-- Boutons -->
    <div style="display: flex; gap: 10px;">
        <button type="submit" class="btn" style="flex: 1; font-size: 16px; padding: 15px;">
            ✅ Confirmer la Réservation
        </button>
        <a href="list.php" class="btn" style="flex: 1; text-align: center; background: #95a5a6; padding: 15px;">
            ❌ Annuler
        </a>
    </div>
</form>

<script>
function toggleRetour(show) {
    document.getElementById('retour-section').style.display = show ? 'block' : 'none';
    if (!show) {
        document.getElementById('voyage-retour').value = '';
    }
    updatePrice();
}

function updatePrice() {
    const places = parseInt(document.querySelector('[name="nombre_places"]').value) || 1;
    const allerSelect = document.getElementById('voyage-aller');
    const retourSelect = document.getElementById('voyage-retour');
    const typeRetour = document.querySelector('[name="type_billet"]:checked').value === 'aller-retour';
    
    let total = 0;
    
    if (allerSelect.value) {
        const prixAller = parseFloat(allerSelect.options[allerSelect.selectedIndex].dataset.prix) || 0;
        total += prixAller * places;
    }
    
    if (typeRetour && retourSelect.value) {
        const prixRetour = parseFloat(retourSelect.options[retourSelect.selectedIndex].dataset.prix) || 0;
        total += prixRetour * places;
    }
    
    document.getElementById('prix-total').textContent = 
        total.toLocaleString('fr-FR') + ' FCFA';
}

// Mise à jour du prix lors du changement du nombre de places
document.querySelector('[name="nombre_places"]').addEventListener('input', updatePrice);
</script>

<?php include '../templates/footer.php'; ?>