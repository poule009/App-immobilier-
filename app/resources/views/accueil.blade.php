<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>App Immobilier - Accueil</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>
<body>
    <!-- HEADER -->
    <header>
        <div class="header-container">
            <div class="logo">
                <i class="fas fa-home"></i>
                Aidara Immobilier
            </div>
            <nav>
                <a href="#">Accueil</a>
                <a href="#">proprietaire</a>
                <a href="#">locataire</a>
                <a href="#">bien immobilier</a>
            </nav>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="hero" id="accueil">
        <div class="hero-content">
            <h1>Aidara immobilier</h1>
            <p>Plateforme pour gérer vos biens immobilier et vos demandes de location avec facilité et sécurité</p>
            <div class="hero-buttons">
                
                <button class="btn-secondary" onclick="document.getElementById('services').scrollIntoView({behavior: 'smooth'})">
                    <i class="fas fa-arrow-down"></i> En Savoir Plus
                </button>
            </div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section class="features">
        <div class="features-container">
            <h2 class="section-title">Pourquoi Nous Choisir ?</h2>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-lock"></i></div>
                    <h3>Sécurisé</h3>
                    <p>Vos données personnelles sont protégées avec les meilleurs standards de sécurité</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                    <h3>Rapide</h3>
                    <p>Processus de demande simple et rapide en quelques minutes</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-headset"></i></div>
                    <h3>Support 24/7</h3>
                    <p>Équipe d'assistance disponible pour répondre à vos questions</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-check-circle"></i></div>
                    <h3>Fiable</h3>
                    <p>Plateforme testée et approuvée par des milliers d'utilisateurs</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-mobile-alt"></i></div>
                    <h3>Mobile</h3>
                    <p>Accédez depuis votre téléphone, tablette ou ordinateur</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                    <h3>Transparent</h3>
                    <p>Suivi en temps réel de votre demande de location</p>
                </div>
            </div>
        </div>
    </section>

    <!-- SERVICES SECTION -->
    <section class="services" id="services">
        <div class="services-container">
            <h2 class="section-title">Nos Services</h2>
            <div class="services-grid">
                <div class="service-card">
                    <i class="fas fa-file-contract" style="font-size: 40px; margin-bottom: 15px;"></i>
                    <h3>Gestion de Dossiers</h3>
                    <p>Organisez et gérez facilement tous vos dossiers de location en un seul endroit</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-search" style="font-size: 40px; margin-bottom: 15px;"></i>
                    <h3>Recherche de Propriétés</h3>
                    <p>Découvrez une large sélection de propriétés correspondant à vos critères</p>
                </div>
                <div class="service-card">
                    <i class="fas fa-handshake" style="font-size: 40px; margin-bottom: 15px;"></i>
                    <h3>Mise en Relation</h3>
                    <p>Connectez-vous avec les propriétaires et agences immobilières vérifiées</p>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW IT WORKS -->
    <section class="how-it-works" id="comment">
        <div class="how-it-works-container">
            <h2 class="section-title">Comment Ça Marche ?</h2>
            <div class="steps">
                <div class="step">
                    <div class="step-number">1</div>
                    <h3>Créer un Compte</h3>
                    <p>Inscrivez-vous et complétez votre profil avec vos informations</p>
                </div>
                <div class="step">
                    <div class="step-number">2</div>
                    <h3>Remplir le Formulaire</h3>
                    <p>Complétez le formulaire de demande avec tous vos détails</p>
                </div>
                <div class="step">
                    <div class="step-number">3</div>
                    <h3>Soumettre Votre Dossier</h3>
                    <p>Envoyez votre dossier pour examen par les propriétaires</p>
                </div>
                <div class="step">
                    <div class="step-number">4</div>
                    <h3>Attendre la Réponse</h3>
                    <p>Recevez une réponse rapidement et concluez votre location</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="cta">
        <div class="cta-content">
            <h2>Prêt à Commencer ?</h2>
            <p>Remplissez votre demande de location dès maintenant et trouvez le logement de vos rêves</p>
            <a href="/locataires/create" class="btn-primary">
                <i class="fas fa-arrow-right"></i> Commencer Maintenant
            </a>
        </div>
    </section>

    <!-- FOOTER -->
    <footer id="contact">
        <div class="footer-container">
            <div class="footer-section">
                <h3><i class="fas fa-home"></i> App Immobilier</h3>
                <p>Votre plateforme de référence pour les demandes de location</p>
            </div>
            <div class="footer-section">
                <h3>Navigation</h3>
                <ul>
                    <li><a href="#accueil">Accueil</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="#comment">Comment ça marche</a></li>
                    <li><a href="/locataires/create">Demander une Location</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Contact</h3>
                <ul>
                    <li><a href="mailto:contact@appimmobilier.com"><i class="fas fa-envelope"></i> contact@appimmobilier.com</a></li>
                    <li><a href="tel:+33612345678"><i class="fas fa-phone"></i> +33 6 12 34 56 78</a></li>
                    <li><a href="#"><i class="fas fa-map-marker-alt"></i> Adresse</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>Réseaux Sociaux</h3>
                <ul>
                    <li><a href="#"><i class="fab fa-facebook"></i> Facebook</a></li>
                    <li><a href="#"><i class="fab fa-twitter"></i> Twitter</a></li>
                    <li><a href="#"><i class="fab fa-linkedin"></i> LinkedIn</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; 2025 App Immobilier. Tous droits réservés.</p>
        </div>
    </footer>
</body>
</html>






    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #333;
            line-height: 1.6;
        }

        /* HEADER */
        header {
            background: linear-gradient(135deg, #82879eff 0%, #fcfbfdff 100%);
            color: white;
            padding: 1rem 0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 20px;
        }

        .logo {
            font-size: 24px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        nav {
            display: flex;
            gap: 30px;
        }

        nav a {
            color: white;
            text-decoration: none;
            transition: opacity 0.3s;
        }

        nav a:hover {
            opacity: 0.8;
        }

        .btn-header {
            background-color: #fff;
            color: #667eea;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s;
        }

        .btn-header:hover {
            background-color: #f0f0f0;
        }

        /* HERO SECTION */
        .hero {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 20px;
            text-align: center;
        }

        .hero-content {
            max-width: 800px;
            margin: 0 auto;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 20px;
            font-weight: bold;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 30px;
            opacity: 0.95;
        }

        .hero-buttons {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary {
            background-color: #fff;
            color: #667eea;
            padding: 15px 40px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s;
            border: none;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-primary:hover {
            background-color: #f0f0f0;
        }

        .btn-secondary {
            background-color: transparent;
            color: white;
            padding: 15px 40px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: bold;
            border: 2px solid white;
            transition: all 0.3s;
            cursor: pointer;
            font-size: 16px;
        }

        .btn-secondary:hover {
            background-color: white;
            color: #667eea;
        }

        /* FEATURES SECTION */
        .features {
            padding: 80px 20px;
            background-color: #f9f9f9;
        }

        .features-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            text-align: center;
            font-size: 36px;
            margin-bottom: 50px;
            color: #333;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 30px;
        }

        .feature-card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .feature-icon {
            font-size: 48px;
            color: #667eea;
            margin-bottom: 15px;
        }

        .feature-card h3 {
            font-size: 20px;
            margin-bottom: 10px;
            color: #333;
        }

        .feature-card p {
            color: #666;
            font-size: 14px;
        }

        /* SERVICES SECTION */
        .services {
            padding: 80px 20px;
            background-color: white;
        }

        .services-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .service-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 40px;
            border-radius: 10px;
            text-align: center;
            transition: transform 0.3s;
        }

        .service-card:hover {
            transform: scale(1.05);
        }

        .service-card h3 {
            font-size: 22px;
            margin-bottom: 15px;
        }

        .service-card p {
            font-size: 14px;
            opacity: 0.95;
        }

        /* HOW IT WORKS */
        .how-it-works {
            padding: 80px 20px;
            background-color: #f9f9f9;
        }

        .how-it-works-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }

        .step {
            background: white;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .step-number {
            background-color: #667eea;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            font-weight: bold;
            margin: 0 auto 15px;
        }

        .step h3 {
            color: #333;
            margin-bottom: 10px;
        }

        .step p {
            color: #666;
            font-size: 14px;
        }

        /* CTA SECTION */
        .cta {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 60px 20px;
            text-align: center;
        }

        .cta-content {
            max-width: 600px;
            margin: 0 auto;
        }

        .cta h2 {
            font-size: 32px;
            margin-bottom: 15px;
        }

        .cta p {
            font-size: 16px;
            margin-bottom: 30px;
            opacity: 0.95;
        }

        /* FOOTER */
        footer {
            background-color: #333;
            color: white;
            padding: 40px 20px;
        }

        .footer-container {
            max-width: 1200px;
            margin: 0 auto;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-bottom: 30px;
        }

        .footer-section h3 {
            margin-bottom: 15px;
            font-size: 18px;
        }

        .footer-section ul {
            list-style: none;
        }

        .footer-section ul li {
            margin-bottom: 10px;
        }

        .footer-section a {
            color: #ddd;
            text-decoration: none;
            transition: color 0.3s;
        }

        .footer-section a:hover {
            color: #667eea;
        }

        .footer-bottom {
            border-top: 1px solid #555;
            padding-top: 20px;
            text-align: center;
            color: #aaa;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            nav {
                gap: 15px;
            }

            .hero h1 {
                font-size: 32px;
            }

            .hero p {
                font-size: 16px;
            }

            .hero-buttons {
                flex-direction: column;
            }

            .btn-primary,
            .btn-secondary {
                width: 100%;
            }

            .section-title {
                font-size: 28px;
            }

            .header-container {
                flex-direction: column;
                gap: 15px;
            }
        }
    </style>
