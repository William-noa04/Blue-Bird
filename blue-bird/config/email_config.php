<?php
// Configuration email pour Blue blird

// Pour Gmail (recommandé pour les tests)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'noafranck04@gmail.com'); // Changez ceci
define('SMTP_PASSWORD', 'nmxi mvka ijbr tkrp'); // Mot de passe d'application Gmail
define('SMTP_FROM_EMAIL', 'noafranck04@gmail.com');
define('SMTP_FROM_NAME', 'Blue blird Transport');

// Pour Mailtrap (pour les tests sans envoyer de vrais emails)
// define('SMTP_HOST', 'smtp.mailtrap.io');
// define('SMTP_PORT', 2525);
// define('SMTP_USERNAME', 'votre-username-mailtrap');
// define('SMTP_PASSWORD', 'votre-password-mailtrap');

// Pour un serveur SMTP local (WAMP avec Mercury ou hMailServer)
// define('SMTP_HOST', 'localhost');
// define('SMTP_PORT', 25);
// define('SMTP_USERNAME', '');
// define('SMTP_PASSWORD', '');

/**
 * Fonction simple d'envoi d'email sans PHPMailer (pour tests rapides)
 */
function envoyerEmailSimple($destinataire, $sujet, $message) {
    $headers = "From: Blue blird <noreply@blueblird.cm>\r\n";
    $headers .= "Reply-To: contact@blueblird.cm\r\n";
    $headers .= "MIME-Version: 1.0\r\n";
    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
    return mail($destinataire, $sujet, $message, $headers);
}

/**
 * Fonction d'envoi d'email avec PHPMailer (plus fiable)
 */
function envoyerEmailPHPMailer($destinataire, $sujet, $message) {
    require_once __DIR__ . '/../phpmailer/PHPMailer.php';
    require_once __DIR__ . '/../phpmailer/SMTP.php';
    require_once __DIR__ . '/../phpmailer/Exception.php';
    
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    
    try {
        // Configuration SMTP
        $mail->isSMTP();
        $mail->Host = SMTP_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = SMTP_USERNAME;
        $mail->Password = SMTP_PASSWORD;
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = SMTP_PORT;
        $mail->CharSet = 'UTF-8';
        
        // Expéditeur et destinataire
        $mail->setFrom(SMTP_FROM_EMAIL, SMTP_FROM_NAME);
        $mail->addAddress($destinataire);
        
        // Contenu
        $mail->isHTML(true);
        $mail->Subject = $sujet;
        $mail->Body = $message;
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("Erreur d'envoi d'email : {$mail->ErrorInfo}");
        return false;
    }
}

/**
 * Génère le contenu HTML de l'email de confirmation
 */
function genererEmailConfirmation($reservation) {
    $html = '
    <!DOCTYPE html>
    <html lang="fr">
    <head>
        <meta charset="UTF-8">
        <style>
            body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
            .container { max-width: 600px; margin: 0 auto; padding: 20px; }
            .header { background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
            .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px; }
            .section { background: white; padding: 20px; margin-bottom: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1); }
            .section-title { color: #2c3e50; font-weight: bold; margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid #3498db; }
            .info-row { display: flex; justify-content: space-between; padding: 10px 0; border-bottom: 1px dashed #ddd; }
            .label { color: #7f8c8d; font-weight: 600; }
            .value { color: #2c3e50; font-weight: bold; }
            .trajet { background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); color: white; padding: 20px; border-radius: 8px; margin: 20px 0; text-align: center; }
            .prix-total { background: #27ae60; color: white; padding: 20px; text-align: center; border-radius: 8px; font-size: 24px; font-weight: bold; }
            .footer { text-align: center; color: #7f8c8d; font-size: 12px; margin-top: 20px; }
            .btn { display: inline-block; padding: 12px 30px; background: #3498db; color: white; text-decoration: none; border-radius: 5px; margin-top: 20px; }
        </style>
    </head>
    <body>
        <div class="container">
            <div class="header">
                <h1>🚌 BLUE blird</h1>
                <p>Confirmation de Réservation</p>
            </div>
            
            <div class="content">
                <p>Bonjour <strong>' . htmlspecialchars($reservation['prenom_client'] . ' ' . $reservation['nom_client']) . '</strong>,</p>
                <p>Votre réservation a été confirmée avec succès !</p>
                
                <div class="section">
                    <div class="section-title">📋 Détails de la Réservation</div>
                    <div class="info-row">
                        <span class="label">Numéro de billet :</span>
                        <span class="value">#' . str_pad($reservation['id_reservation'], 6, '0', STR_PAD_LEFT) . '</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Nombre de places :</span>
                        <span class="value">' . $reservation['nombre_places'] . '</span>
                    </div>
                    <div class="info-row">
                        <span class="label">Type de billet :</span>
                        <span class="value">' . ($reservation['type_billet'] === 'aller-retour' ? 'Aller-Retour' : 'Aller Simple') . '</span>
                    </div>
                </div>
                
                <div class="trajet">
                    <h3>✈️ VOYAGE ALLER</h3>
                    <p style="font-size: 20px; margin: 15px 0;">
                        <strong>' . htmlspecialchars($reservation['voyage_depart']) . '</strong> → 
                        <strong>' . htmlspecialchars($reservation['voyage_destination']) . '</strong>
                    </p>
                    <p>📅 ' . date('d/m/Y', strtotime($reservation['voyage_date'])) . '</p>
                    <p>🚌 Bus : ' . htmlspecialchars($reservation['bus_numero']) . '</p>
                </div>';
    
    if ($reservation['type_billet'] === 'aller-retour' && !empty($reservation['retour_depart'])) {
        $html .= '
                <div class="trajet" style="background: linear-gradient(135deg, #9b59b6 0%, #8e44ad 100%);">
                    <h3>🔄 VOYAGE RETOUR</h3>
                    <p style="font-size: 20px; margin: 15px 0;">
                        <strong>' . htmlspecialchars($reservation['retour_depart']) . '</strong> → 
                        <strong>' . htmlspecialchars($reservation['retour_destination']) . '</strong>
                    </p>
                    <p>📅 ' . date('d/m/Y', strtotime($reservation['retour_date'])) . '</p>
                    <p>🚌 Bus : ' . htmlspecialchars($reservation['bus_retour_numero']) . '</p>
                </div>';
    }
    
    $html .= '
                <div class="prix-total">
                    💰 PRIX TOTAL : ' . number_format($reservation['prix_total'], 0, ',', ' ') . ' FCFA
                </div>
                
                <div style="text-align: center;">
                    <a href="http://localhost/blue-blird/reservations/billet.php?id=' . $reservation['id_reservation'] . '" class="btn">
                        🎫 Voir mon billet
                    </a>
                </div>
                
                <div class="section" style="margin-top: 20px;">
                    <div class="section-title">⚠️ Informations Importantes</div>
                    <ul>
                        <li>Présentez-vous <strong>30 minutes avant le départ</strong></li>
                        <li>Munissez-vous d\'une pièce d\'identité</li>
                        <li>Ce billet est nominatif et non transférable</li>
                        <li>En cas d\'annulation, contactez-nous au moins 24h à l\'avance</li>
                    </ul>
                </div>
                
                <div class="footer">
                    <p><strong>Blue blird Transport</strong></p>
                    <p>📞 +237 6XX XX XX XX | 📧 contact@blueblird.cm</p>
                    <p>© ' . date('Y') . ' Blue blird. Tous droits réservés.</p>
                </div>
            </div>
        </div>
    </body>
    </html>';
    
    return $html;
}
?>