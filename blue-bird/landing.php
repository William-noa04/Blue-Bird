<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Blue Blird Transport - Votre Partenaire de Voyage au Cameroun</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            overflow-x: hidden;
            color: #333;
        }
        
        /* Navigation fixe */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            background: rgba(44, 62, 80, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            z-index: 1000;
            transition: all 0.3s ease;
        }
        
        .navbar.scrolled {
            background: rgba(44, 62, 80, 1);
            box-shadow: 0 4px 30px rgba(0,0,0,0.2);
        }
        
        .nav-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 80px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            color: white;
            text-decoration: none;
            font-size: 1.8em;
            font-weight: 800;
            transition: transform 0.3s ease;
        }
        
        .logo:hover {
            transform: scale(1.05);
        }
        
        .logo i {
            color: #3498db;
            font-size: 1.3em;
            animation: bounce 2s infinite;
        }
        
        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-5px); }
        }
        
        .nav-links {
            display: flex;
            gap: 10px;
            align-items: center;
        }
        
        .nav-links a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            border-radius: 8px;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 0.95em;
        }
        
        .nav-links a:hover {
            background: rgba(52, 152, 219, 0.2);
            transform: translateY(-2px);
        }
        
        .nav-links .btn-primary {
            background: linear-gradient(135deg, #3498db, #2980b9);
            padding: 12px 25px;
            box-shadow: 0 4px 15px rgba(52, 152, 219, 0.3);
        }
        
        .nav-links .btn-primary:hover {
            box-shadow: 0 6px 20px rgba(52, 152, 219, 0.4);
            background: linear-gradient(135deg, #2980b9, #3498db);
        }
        
        .nav-links .btn-secondary {
            background: linear-gradient(135deg, #27ae60, #229954);
            padding: 12px 25px;
            box-shadow: 0 4px 15px rgba(39, 174, 96, 0.3);
        }
        
        .nav-links .btn-secondary:hover {
            box-shadow: 0 6px 20px rgba(39, 174, 96, 0.4);
            background: linear-gradient(135deg, #229954, #27ae60);
        }
        
        /* Hero Section */
        .hero {
            position: relative;
            height: 100vh;
            background: linear-gradient(135deg, rgba(44, 62, 80, 0.85), rgba(52, 152, 219, 0.75)),
                        url('images/bus-hero.jpg') center/cover fixed;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            padding-top: 80px;
        }
        
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: radial-gradient(circle at center, transparent 0%, rgba(0,0,0,0.4) 100%);
        }
        
        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 1000px;
            padding: 0 30px;
            animation: fadeInUp 1s ease;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .hero h1 {
            font-size: 4.5em;
            margin-bottom: 25px;
            text-shadow: 4px 4px 20px rgba(0,0,0,0.5);
            font-weight: 900;
            letter-spacing: 1px;
            line-height: 1.2;
        }
        
        .hero p {
            font-size: 1.6em;
            margin-bottom: 40px;
            text-shadow: 2px 2px 10px rgba(0,0,0,0.5);
            opacity: 0.95;
            line-height: 1.5;
        }
        
        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        .hero-btn {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            padding: 18px 40px;
            font-size: 1.2em;
            font-weight: 700;
            text-decoration: none;
            border-radius: 50px;
            transition: all 0.4s ease;
            box-shadow: 0 8px 30px rgba(0,0,0,0.3);
            position: relative;
            overflow: hidden;
        }
        
        .hero-btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255,255,255,0.3);
            transition: all 0.6s ease;
            transform: translate(-50%, -50%);
        }
        
        .hero-btn:hover::before {
            width: 400px;
            height: 400px;
        }
        
        .hero-btn span {
            position: relative;
            z-index: 1;
        }
        
        .hero-btn.primary {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
        }
        
        .hero-btn.primary:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(52, 152, 219, 0.5);
        }
        
        .hero-btn.secondary {
            background: linear-gradient(135deg, #27ae60, #229954);
            color: white;
        }
        
        .hero-btn.secondary:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 40px rgba(39, 174, 96, 0.5);
        }
        
        /* Stats Section */
        .stats {
            background: white;
            padding: 60px 30px;
            margin-top: -50px;
            position: relative;
            z-index: 10;
        }
        
        .stats-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 40px;
        }
        
        .stat-card {
            text-align: center;
            padding: 30px;
            background: linear-gradient(135deg, #f8f9fa, #fff);
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.12);
        }
        
        .stat-icon {
            width: 80px;
            height: 80px;
            margin: 0 auto 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5em;
            color: white;
            background: linear-gradient(135deg, #3498db, #2980b9);
        }
        
        .stat-card:nth-child(2) .stat-icon {
            background: linear-gradient(135deg, #27ae60, #229954);
        }
        
        .stat-card:nth-child(3) .stat-icon {
            background: linear-gradient(135deg, #f39c12, #e67e22);
        }
        
        .stat-card:nth-child(4) .stat-icon {
            background: linear-gradient(135deg, #9b59b6, #8e44ad);
        }
        
        .stat-number {
            font-size: 3em;
            font-weight: 900;
            color: #2c3e50;
            margin-bottom: 10px;
        }
        
        .stat-label {
            color: #7f8c8d;
            font-size: 1.1em;
            font-weight: 600;
        }
        
        /* Services Section */
        .services {
            padding: 100px 30px;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 60px;
        }
        
        .section-title h2 {
            font-size: 3em;
            color: #2c3e50;
            margin-bottom: 15px;
            position: relative;
            display: inline-block;
        }
        
        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg, #3498db, #27ae60);
            border-radius: 2px;
        }
        
        .section-title p {
            color: #7f8c8d;
            font-size: 1.2em;
            margin-top: 20px;
        }
        
        .services-grid {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 40px;
        }
        
        .service-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            box-shadow: 0 10px 40px rgba(0,0,0,0.1);
            transition: all 0.4s ease;
            position: relative;
            overflow: hidden;
        }
        
        .service-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(135deg, transparent, rgba(52, 152, 219, 0.05));
            transform: rotate(45deg);
            transition: all 0.6s ease;
        }
        
        .service-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.15);
        }
        
        .service-card:hover::before {
            top: -100%;
            right: -100%;
        }
        
        .service-icon {
            width: 100px;
            height: 100px;
            margin: 0 auto 25px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 3em;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white;
            position: relative;
            box-shadow: 0 10px 30px rgba(52, 152, 219, 0.3);
        }
        
        .service-card:nth-child(2) .service-icon {
            background: linear-gradient(135deg, #27ae60, #229954);
            box-shadow: 0 10px 30px rgba(39, 174, 96, 0.3);
        }
        
        .service-card:nth-child(3) .service-icon {
            background: linear-gradient(135deg, #f39c12, #e67e22);
            box-shadow: 0 10px 30px rgba(243, 156, 18, 0.3);
        }
        
        .service-card:nth-child(4) .service-icon {
            background: linear-gradient(135deg, #9b59b6, #8e44ad);
            box-shadow: 0 10px 30px rgba(155, 89, 182, 0.3);
        }
        
        .service-card:nth-child(5) .service-icon {
            background: linear-gradient(135deg, #e74c3c, #c0392b);
            box-shadow: 0 10px 30px rgba(231, 76, 60, 0.3);
        }
        
        .service-card:nth-child(6) .service-icon {
            background: linear-gradient(135deg, #1abc9c, #16a085);
            box-shadow: 0 10px 30px rgba(26, 188, 156, 0.3);
        }
        
        .service-card h3 {
            font-size: 1.8em;
            color: #2c3e50;
            margin-bottom: 15px;
            position: relative;
        }
        
        .service-card p {
            color: #7f8c8d;
            line-height: 1.8;
            font-size: 1.05em;
            position: relative;
        }
        
        /* CTA Section */
        .cta-section {
            padding: 100px 30px;
            background: linear-gradient(135deg, #2c3e50, #34495e);
            color: white;
            text-align: center;
        }
        
        .cta-section h2 {
            font-size: 3em;
            margin-bottom: 20px;
        }
        
        .cta-section p {
            font-size: 1.3em;
            margin-bottom: 40px;
            opacity: 0.9;
        }
        
        .cta-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }
        
        /* Footer */
        footer {
            background: linear-gradient(135deg, #2c3e50 0%, #1a252f 100%);
            color: white;
            padding: 60px 30px 30px;
        }
        
        .footer-content {
            max-width: 1400px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 50px;
            margin-bottom: 40px;
        }
        
        .footer-section h3 {
            color: #3498db;
            margin-bottom: 25px;
            font-size: 1.5em;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .footer-section p,
        .footer-section a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            line-height: 2;
            display: block;
            transition: all 0.3s ease;
        }
        
        .footer-section a:hover {
            color: #3498db;
            transform: translateX(5px);
        }
        
        .social-links {
            display: flex;
            gap: 15px;
            margin-top: 20px;
        }
        
        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: rgba(255,255,255,0.1);
            color: white;
            font-size: 1.3em;
            transition: all 0.3s ease;
        }
        
        .social-links a:hover {
            background: #3498db;
            transform: translateY(-5px);
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 30px;
            text-align: center;
            color: rgba(255,255,255,0.6);
        }
        
        .footer-bottom p {
            margin: 10px 0;
        }
        
        /* Mobile Menu */
        .mobile-menu-btn {
            display: none;
            color: white;
            font-size: 1.5em;
            cursor: pointer;
            padding: 10px;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            .hero h1 {
                font-size: 2.5em;
            }
            
            .hero p {
                font-size: 1.2em;
            }
            
            .hero-buttons {
                flex-direction: column;
            }
            
            .section-title h2 {
                font-size: 2em;
            }
            
            .services-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    
    <!-- Navigation -->
    <nav class="navbar" id="navbar">
        <div class="nav-container">
            <a href="landing.php" class="logo">
                <i class="fas fa-bus-alt"></i>
                <span>Blue Bird</span>
            </a>
            <div class="nav-links">
                <a href="#services">Services</a>
                <a href="#about">À Propos</a>
                <a href="#contact">Contact</a>
                <a href="auth/login.php" class="btn-primary">
                    <i class="fas fa-sign-in-alt"></i> Connexion
                </a>
                <a href="auth/register.php" class="btn-secondary">
                    <i class="fas fa-user-plus"></i> S'inscrire
                </a>
            </div>
            <div class="mobile-menu-btn">
                <i class="fas fa-bars"></i>
            </div>
        </div>
    </nav>
    
    <!-- Hero Section -->
    <section class="hero">
        <div class="hero-content">
            <h1>Voyagez en Toute Sérénité</h1>
            <p>Blue Bird, votre partenaire de confiance pour tous vos déplacements à travers le Cameroun. Confort, Sécurité et Ponctualité garantis.</p>
            <div class="hero-buttons">
                <a href="auth/register.php" class="hero-btn primary">
                    <i class="fas fa-ticket-alt"></i>
                    <span>Réserver Maintenant</span>
                </a>
                <a href="#services" class="hero-btn secondary">
                    <i class="fas fa-info-circle"></i>
                    <span>Découvrir Nos Services</span>
                </a>
            </div>
        </div>
    </section>
    
    <!-- Stats -->
    <section class="stats">
        <div class="stats-container">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-bus"></i>
                </div>
                <div class="stat-number">50+</div>
                <div class="stat-label">Bus Modernes</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-map-marked-alt"></i>
                </div>
                <div class="stat-number">100+</div>
                <div class="stat-label">Destinations</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="stat-number">10K+</div>
                <div class="stat-label">Clients Satisfaits</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-award"></i>
                </div>
                <div class="stat-number">15+</div>
                <div class="stat-label">Années d'Expérience</div>
            </div>
        </div>
    </section>
    
    <!-- Services -->
    <section class="services" id="services">
        <div class="section-title">
            <h2>Nos Services</h2>
            <p>Des solutions complètes pour tous vos besoins de transport</p>
        </div>
        
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <h3>Réservation en Ligne</h3>
                <p>Réservez vos billets facilement depuis chez vous. Choix entre aller simple et aller-retour disponible.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-box"></i>
                </div>
                <h3>Envoi de Colis</h3>
                <p>Expédiez vos colis partout au Cameroun en toute sécurité avec suivi en temps réel.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-route"></i>
                </div>
                <h3>Voyages Confortables</h3>
                <p>Bus modernes climatisés avec sièges confortables pour des trajets agréables.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3>Sécurité Maximale</h3>
                <p>Chauffeurs expérimentés et véhicules régulièrement entretenus pour votre sécurité.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Ponctualité</h3>
                <p>Respect strict des horaires de départ et d'arrivée. Votre temps est précieux.</p>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>Support Client 24/7</h3>
                <p>Notre équipe est disponible à tout moment pour répondre à vos questions.</p>
            </div>
        </div>
    </section>
    
    <!-- CTA Section -->
    <section class="cta-section" id="about">
        <h2>Prêt à Voyager avec Nous ?</h2>
        <p>Rejoignez des milliers de voyageurs satisfaits et profitez d'une expérience de transport exceptionnelle</p>
        <div class="cta-buttons">
            <a href="auth/register.php" class="hero-btn secondary">
                <i class="fas fa-user-plus"></i>
                <span>Créer un Compte Gratuit</span>
            </a>
            <a href="auth/login.php" class="hero-btn primary">
                <i class="fas fa-sign-in-alt"></i>
                <span>Se Connecter</span>
            </a>
        </div>
    </section>
    
    <!-- Footer -->
    <footer id="contact">
        <div class="footer-content">
            <div class="footer-section">
                <h3><i class="fas fa-bus"></i> Blue Bird Transport</h3>
                <p>Votre partenaire de confiance pour tous vos déplacements au Cameroun. Confort, sécurité et ponctualité garantis.</p>
                <div class="social-links">
                    <a href="https://www.facebook.com/people/BLUEBIRD-EXPRESS/100083408990865/" target="_blank">
                        <i class="fab fa-facebook"></i>
                    </a>
                    <a href="https://www.instagram.com/bluebirdexpress237/" target="_blank">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="#"><i class="fab fa-whatsapp"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                </div>
            </div>
            
            <div class="footer-section">
                <h3><i class="fas fa-link"></i> Liens Rapides</h3>
                <a href="auth/login.php">Connexion</a>
                <a href="auth/register.php">Inscription</a>
                <a href="#services">Nos Services</a>
                <a href="#about">À Propos</a>
                <a href="#contact">Contact</a>
            </div>
            
            <div class="footer-section">
                <h3><i class="fas fa-phone"></i> Contact</h3>
                <p><i class="fas fa-map-marker-alt"></i> Yaoundé, Cameroun</p>
                <p><i class="fas fa-phone"></i> +237 655 96 23 84</p>
                <p><i class="fas fa-envelope"></i> contact@blueblird.cm</p>
                <p><i class="fas fa-globe"></i> www.blueblird.cm</p>
            </div>
            
            <div class="footer-section">
                <h3><i class="fas fa-clock"></i> Horaires</h3>
                <p><strong>Lundi - Vendredi</strong><br>6h00 - 20h00</p>
                <p><strong>Samedi</strong><br>6h00 - 18h00</p>
                <p><strong>Dimanche</strong><br>7h00 - 15h00</p>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?= date('Y') ?> <strong>Blue Bird Transport</strong>. Tous droits réservés.</p>
            <p>Conçu avec <i class="fas fa-heart" style="color: #e74c3c;"></i> au Cameroun</p>
        </div>
    </footer>
    
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
        
        // Smooth scroll
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });
    </script>
    
</body>
</html>