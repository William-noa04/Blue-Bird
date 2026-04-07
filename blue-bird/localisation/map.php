<?php include '../templates/header.php'; ?>

<h2><i class="fas fa-map-marker-alt"></i> Localisation de l'Agence Blue blird</h2>

<style>
    .map-container {
        background: white;
        border-radius: 15px;
        padding: 30px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        margin-bottom: 30px;
    }
    
    #map {
        width: 100%;
        height: 600px;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        margin-bottom: 20px;
    }
    
    .controls {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 25px;
    }
    
    .control-card {
        background: linear-gradient(135deg, #f8f9fa, #fff);
        padding: 20px;
        border-radius: 12px;
        border: 2px solid #e9ecef;
        transition: all 0.3s ease;
    }
    
    .control-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.1);
        border-color: #3498db;
    }
    
    .control-card h3 {
        color: #2c3e50;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 1.1em;
    }
    
    .control-card h3 i {
        color: #3498db;
        font-size: 1.3em;
    }
    
    .control-card p {
        color: #7f8c8d;
        line-height: 1.8;
        margin-bottom: 15px;
    }
    
    .info-row {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px;
        background: white;
        border-radius: 8px;
        margin-bottom: 10px;
        border-left: 3px solid #3498db;
    }
    
    .info-row i {
        color: #3498db;
        font-size: 1.2em;
        width: 25px;
    }
    
    .btn-route {
        width: 100%;
        padding: 15px;
        background: linear-gradient(135deg, #3498db, #2980b9);
        color: white;
        border: none;
        border-radius: 10px;
        font-size: 1.1em;
        font-weight: 600;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
    }
    
    .btn-route:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
    }
    
    .btn-route:disabled {
        background: #95a5a6;
        cursor: not-allowed;
        transform: none;
    }
    
    .loading {
        display: none;
        text-align: center;
        padding: 20px;
        color: #3498db;
        font-weight: 600;
    }
    
    .loading.active {
        display: block;
    }
    
    .route-info {
        background: linear-gradient(135deg, #27ae60, #229954);
        color: white;
        padding: 20px;
        border-radius: 12px;
        margin-top: 20px;
        display: none;
        animation: slideDown 0.5s ease;
    }
    
    .route-info.active {
        display: block;
    }
    
    .route-info h3 {
        color: white;
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .route-detail {
        display: flex;
        justify-content: space-between;
        padding: 12px;
        background: rgba(255,255,255,0.2);
        border-radius: 8px;
        margin-bottom: 10px;
        backdrop-filter: blur(10px);
    }
    
    .route-detail:last-child {
        margin-bottom: 0;
    }
    
    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .alert {
        padding: 15px 20px;
        border-radius: 10px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    
    .alert-warning {
        background: #fff3cd;
        color: #856404;
        border-left: 4px solid #f39c12;
    }
    
    .alert-error {
        background: #f8d7da;
        color: #721c24;
        border-left: 4px solid #e74c3c;
    }
</style>

<div class="map-container">
    
    <!-- Message d'alerte -->
    <div id="alert" style="display: none;"></div>
    
    <!-- Contrôles -->
    <div class="controls">
        
        <!-- Position de l'agence -->
        <div class="control-card">
            <h3><i class="fas fa-building"></i> Agence Blue blird</h3>
            <p>Notre agence principale à Yaoundé</p>
            <div class="info-row">
                <i class="fas fa-map-marker-alt"></i>
                <span><strong>Yaoundé, Cameroun</strong></span>
            </div>
            <div class="info-row">
                <i class="fas fa-phone"></i>
                <span>+237 655 96 23 84</span>
            </div>
            <div class="info-row">
                <i class="fas fa-clock"></i>
                <span>Lun-Ven: 6h-20h</span>
            </div>
        </div>
        
        <!-- Votre position -->
        <div class="control-card">
            <h3><i class="fas fa-location-arrow"></i> Votre Position</h3>
            <p id="user-location-text">Cliquez pour localiser votre position</p>
            <button id="btn-locate" class="btn-route">
                <i class="fas fa-crosshairs"></i>
                <span>Me Localiser</span>
            </button>
        </div>
        
        <!-- Itinéraire -->
        <div class="control-card">
            <h3><i class="fas fa-route"></i> Calculer l'Itinéraire</h3>
            <p>Obtenez les directions depuis votre position</p>
            <button id="btn-route" class="btn-route" disabled>
                <i class="fas fa-directions"></i>
                <span>Afficher l'Itinéraire</span>
            </button>
        </div>
        
    </div>
    
    <!-- Chargement -->
    <div id="loading" class="loading">
        <i class="fas fa-spinner fa-spin" style="font-size: 2em;"></i>
        <p>Calcul de l'itinéraire en cours...</p>
    </div>
    
    <!-- Carte -->
    <div id="map"></div>
    
    <!-- Informations sur l'itinéraire -->
    <div id="route-info" class="route-info">
        <h3><i class="fas fa-info-circle"></i> Détails de l'Itinéraire</h3>
        <div class="route-detail">
            <span><i class="fas fa-road"></i> Distance:</span>
            <strong id="distance">-</strong>
        </div>
        <div class="route-detail">
            <span><i class="fas fa-clock"></i> Durée estimée:</span>
            <strong id="duration">-</strong>
        </div>
        <div class="route-detail">
            <span><i class="fas fa-car"></i> Mode de transport:</span>
            <strong>Voiture</strong>
        </div>
    </div>
    
</div>

<!-- Leaflet CSS -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<!-- Leaflet JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<!-- Leaflet Routing Machine (pour les itinéraires) -->
<link rel="stylesheet" href="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.css" />
<script src="https://unpkg.com/leaflet-routing-machine@3.2.12/dist/leaflet-routing-machine.js"></script>

<script>
    // Coordonnées de l'agence Blue blird à Yaoundé
    // Remplacez par les vraies coordonnées de votre agence
    const agenceCoords = [3.877572, 11.547150]; // Centre de Yaoundé (à ajuster)
    
    let map;
    let userMarker;
    let agenceMarker;
    let routingControl;
    let userCoords = null;
    
    // Initialisation de la carte
    function initMap() {
        map = L.map('map').setView(agenceCoords, 13);
        
        // Tile layer OpenStreetMap
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap contributors',
            maxZoom: 19
        }).addTo(map);
        
        // Marqueur de l'agence
        const agenceIcon = L.divIcon({
            className: 'custom-marker',
            html: `<div style="background: #3498db; width: 40px; height: 40px; border-radius: 50%; 
                   display: flex; align-items: center; justify-content: center; 
                   box-shadow: 0 4px 10px rgba(0,0,0,0.3); border: 3px solid white;">
                   <i class="fas fa-bus" style="color: white; font-size: 20px;"></i>
                   </div>`,
            iconSize: [40, 40],
            iconAnchor: [20, 20]
        });
        
        agenceMarker = L.marker(agenceCoords, { icon: agenceIcon })
            .addTo(map)
            .bindPopup(`
                <div style="text-align: center; padding: 10px;">
                    <h3 style="color: #2c3e50; margin-bottom: 10px;">
                        <i class="fas fa-bus"></i> Blue blird
                    </h3>
                    <p style="margin: 5px 0;"><strong>Agence Principale</strong></p>
                    <p style="color: #7f8c8d;">Yaoundé, Cameroun</p>
                    <hr style="margin: 10px 0;">
                    <p><i class="fas fa-phone"></i> +237 655 96 23 84</p>
                    <a href="tel:+237655962384" style="display: inline-block; margin-top: 10px; 
                       padding: 8px 15px; background: #3498db; color: white; 
                       text-decoration: none; border-radius: 5px;">
                        Appeler
                    </a>
                </div>
            `).openPopup();
    }
    
    // Géolocalisation de l'utilisateur
    document.getElementById('btn-locate').addEventListener('click', function() {
        const btn = this;
        const originalText = btn.innerHTML;
        
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Localisation...';
        btn.disabled = true;
        
        if (!navigator.geolocation) {
            showAlert('error', 'La géolocalisation n\'est pas supportée par votre navigateur');
            btn.innerHTML = originalText;
            btn.disabled = false;
            return;
        }
        
        navigator.geolocation.getCurrentPosition(
            function(position) {
                userCoords = [position.coords.latitude, position.coords.longitude];
                
                // Supprimer l'ancien marqueur utilisateur
                if (userMarker) {
                    map.removeLayer(userMarker);
                }
                
                // Créer le marqueur de l'utilisateur
                const userIcon = L.divIcon({
                    className: 'custom-marker',
                    html: `<div style="background: #27ae60; width: 35px; height: 35px; border-radius: 50%; 
                           display: flex; align-items: center; justify-content: center; 
                           box-shadow: 0 4px 10px rgba(0,0,0,0.3); border: 3px solid white;">
                           <i class="fas fa-user" style="color: white; font-size: 16px;"></i>
                           </div>`,
                    iconSize: [35, 35],
                    iconAnchor: [17.5, 17.5]
                });
                
                userMarker = L.marker(userCoords, { icon: userIcon })
                    .addTo(map)
                    .bindPopup(`
                        <div style="text-align: center; padding: 10px;">
                            <h3 style="color: #27ae60; margin-bottom: 10px;">
                                <i class="fas fa-map-marker-alt"></i> Vous êtes ici
                            </h3>
                            <p style="color: #7f8c8d;">Votre position actuelle</p>
                        </div>
                    `);
                
                // Ajuster la vue pour voir les deux marqueurs
                const bounds = L.latLngBounds([userCoords, agenceCoords]);
                map.fitBounds(bounds, { padding: [50, 50] });
                
                // Mettre à jour le texte
                document.getElementById('user-location-text').textContent = 
                    `Position détectée: ${userCoords[0].toFixed(4)}, ${userCoords[1].toFixed(4)}`;
                
                // Activer le bouton d'itinéraire
                document.getElementById('btn-route').disabled = false;
                
                btn.innerHTML = '<i class="fas fa-check"></i> Position Détectée';
                
                showAlert('success', 'Votre position a été détectée avec succès !');
                
                setTimeout(() => {
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                }, 2000);
            },
            function(error) {
                let message = 'Impossible de vous localiser';
                
                switch(error.code) {
                    case error.PERMISSION_DENIED:
                        message = 'Vous avez refusé l\'accès à votre position';
                        break;
                    case error.POSITION_UNAVAILABLE:
                        message = 'Informations de localisation indisponibles';
                        break;
                    case error.TIMEOUT:
                        message = 'La demande de localisation a expiré';
                        break;
                }
                
                showAlert('error', message);
                btn.innerHTML = originalText;
                btn.disabled = false;
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            }
        );
    });
    
    // Calculer et afficher l'itinéraire
    document.getElementById('btn-route').addEventListener('click', function() {
        if (!userCoords) {
            showAlert('warning', 'Veuillez d\'abord activer la géolocalisation');
            return;
        }
        
        document.getElementById('loading').classList.add('active');
        
        // Supprimer l'ancien itinéraire
        if (routingControl) {
            map.removeControl(routingControl);
        }
        
        // Créer le contrôle d'itinéraire
        routingControl = L.Routing.control({
            waypoints: [
                L.latLng(userCoords[0], userCoords[1]),
                L.latLng(agenceCoords[0], agenceCoords[1])
            ],
            routeWhileDragging: true,
            lineOptions: {
                styles: [{ color: '#3498db', opacity: 0.8, weight: 6 }]
            },
            createMarker: function() { return null; }, // Ne pas créer de marqueurs supplémentaires
            addWaypoints: false,
            draggableWaypoints: false,
            fitSelectedRoutes: true,
            showAlternatives: false
        }).addTo(map);
        
        // Événement quand l'itinéraire est trouvé
        routingControl.on('routesfound', function(e) {
            const route = e.routes[0];
            const distance = (route.summary.totalDistance / 1000).toFixed(2);
            const duration = Math.round(route.summary.totalTime / 60);
            
            document.getElementById('distance').textContent = distance + ' km';
            document.getElementById('duration').textContent = duration + ' min';
            document.getElementById('route-info').classList.add('active');
            document.getElementById('loading').classList.remove('active');
            
            showAlert('success', `Itinéraire calculé: ${distance} km en ${duration} minutes`);
        });
        
        // Masquer le panneau d'instructions par défaut
        setTimeout(() => {
            const routingContainer = document.querySelector('.leaflet-routing-container');
            if (routingContainer) {
                routingContainer.style.display = 'none';
            }
        }, 100);
    });
    
    // Fonction pour afficher les alertes
    function showAlert(type, message) {
        const alertDiv = document.getElementById('alert');
        const icons = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            warning: 'fa-exclamation-triangle'
        };
        
        const colors = {
            success: { bg: '#d4edda', color: '#155724', border: '#27ae60' },
            error: { bg: '#f8d7da', color: '#721c24', border: '#e74c3c' },
            warning: { bg: '#fff3cd', color: '#856404', border: '#f39c12' }
        };
        
        const style = colors[type] || colors.info;
        
        alertDiv.innerHTML = `
            <i class="fas ${icons[type]}"></i>
            <span>${message}</span>
        `;
        alertDiv.className = 'alert';
        alertDiv.style.background = style.bg;
        alertDiv.style.color = style.color;
        alertDiv.style.borderLeft = `4px solid ${style.border}`;
        alertDiv.style.display = 'flex';
        
        setTimeout(() => {
            alertDiv.style.display = 'none';
        }, 5000);
    }
    
    // Initialiser la carte au chargement
    initMap();
</script>

<?php include '../templates/footer.php'; ?>