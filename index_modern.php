<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Form'Campus - Inscrivez-vous à nos formations professionnelles">
    <title>Form'Campus - Formations Professionnelles</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header>
        <div class="header-container">
            <div class="logo">
                <img src="images/logooma.png" alt="Logo Form'Campus">
                <span>Form'Campus</span>
            </div>
            <nav>
                <ul>
                    <li><a href="index_modern.php">Accueil</a></li>
                    <li><a href="formations.php">Formations</a></li>
                    <li><a href="inscription.php">S'inscrire</a></li>
                    <?php if (isset($_SESSION['user_id']) && isset($_SESSION['is_admin']) && $_SESSION['is_admin']): ?>
                        <li><a href="admin_formations.php"> Gestion Formations</a></li>
                    
                    <?php endif; ?>
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <li><a href="login.php" class="btn-login">Connexion</a></li>
                    <?php endif; ?>
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <li><a href="logout.php" class="btn-logout">Deconnexion</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <main>
        <!-- Hero Section Moderne -->
        <section class="hero">
            <div class="hero-container">
                <div class="hero-content">
                    <h1>Transformez Votre Carrière Avec Nous</h1>
                    <p>Rejoignez Form'Campus et accédez à des formations de qualité professionnelle. Nos experts vous offrent les meilleurs outils pour réussir votre transformation digitale.</p>
                    <div class="hero-buttons">
                        <a href="formations.php" class="btn btn-primary">🚀 Découvrir les Formations</a>
                        <a href="inscription.php" class="btn btn-secondary" style="border: 2px solid white; background: transparent; color: white;">📚 S'inscrire Maintenant</a>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="images/logo.png" alt="Formation professionnelle" style="padding: 30px; background: rgba(255,255,255,0.1);">
                </div>
            </div>
        </section>

        <!-- About Section -->
        <section class="about-section">
            <div class="about-content">
                <div class="about-badge">
                    <span> Notre Approche Unique</span>
                </div>
                
                <h2>Laissez-nous Faire le Travail Pour Que Vous Puissiez Vous Concentrer Sur Ce qui Compte.</h2>
                
                <p>Form'Campus offre une plateforme complète d'apprentissage avec des cours de qualité, des instructeurs experts et un environnement d'apprentissage optimal. Nous nous engageons à transformer votre carrière et vous aider à atteindre vos objectifs professionnels.</p>
                
                <div class="about-stats">
                    <div class="about-stat">
                        <span class="stat-number">10K+</span>
                        <span class="stat-desc">Apprenants Actifs</span>
                    </div>
                    <div class="about-stat">
                        <span class="stat-number">500+</span>
                        <span class="stat-desc">Cours Disponibles</span>
                    </div>
                    <div class="about-stat">
                        <span class="stat-number">99%</span>
                        <span class="stat-desc">Satisfaction Client</span>
                    </div>
                </div>
                
                <ul class="features-list">
                    <li>Certifications reconnues internationalement</li>
                    <li>Instructeurs expérimentés et passionnés</li>
                    <li>Projets pratiques et concrets</li>
                    <li>Accès mondial et communauté active</li>
                    <li>Suivi de progression détaillé</li>
                    <li>Certificat de complétion professionnel</li>
                </ul>

                <div class="about-cta">
                    <a href="formations.php" class="btn btn-primary">Découvrir nos Formations →</a>
                    <a href="inscription.php" class="btn btn-outline">Commencer Gratuitement</a>
                </div>
            </div>
            
            <div class="about-image-wrapper">
                <div class="about-image">
                    <img src="images/img1.png" alt="À propos de Form'Campus" style="padding: 50px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                </div>
                <div class="about-image-accent"></div>
            </div>
        </section>

        <!-- Stats Section - Rejoignez Nos Clients -->
        <section class="stats-section">
            <div class="stats-section-header">
                <div class="stats-badge">🌟 Notre Communauté Grandissante</div>
                <h2>Rejoignez Nos Clients Heureux</h2>
                <p>Plus de 30,000 apprenants satisfaits nous font confiance chaque jour</p>
            </div>
            
            <div class="stats-grid-modern">
                <div class="stat-item-modern">
                    <div class="stat-icon">👥</div>
                    <div class="stat-number-large">30K+</div>
                    <div class="stat-label">Étudiants Satisfaits</div>
                    <div class="stat-subtext">Une communauté active et engagée</div>
                </div>
                
                <div class="stat-item-modern">
                    <div class="stat-icon">📚</div>
                    <div class="stat-number-large">150+</div>
                    <div class="stat-label">Formations Disponibles</div>
                    <div class="stat-subtext">Couvrant tous les domaines technologiques</div>
                </div>
                
                <div class="stat-item-modern">
                    <div class="stat-icon">⭐</div>
                    <div class="stat-number-large">98%</div>
                    <div class="stat-label">Taux de Satisfaction</div>
                    <div class="stat-subtext">Excellence confirmée par nos apprenants</div>
                </div>
                
                <div class="stat-item-modern">
                    <div class="stat-icon">🚀</div>
                    <div class="stat-number-large">24/7</div>
                    <div class="stat-label">Support Client</div>
                    <div class="stat-subtext">Toujours là pour vous aider</div>
                </div>
            </div>

            <!-- Additional Benefits -->
            <div class="benefits-section">
                <h3 style="text-align: center; margin-bottom: 40px; font-size: 28px;">Pourquoi Nous Choisir ?</h3>
                <div class="benefits-grid">
                    <div class="benefit-card">
                        <div class="benefit-icon">🎯</div>
                        <h4>Objectifs Clairs</h4>
                        <p>Des parcours structurés et définis pour atteindre vos objectifs professionnels rapidement.</p>
                    </div>
                    <div class="benefit-card">
                        <div class="benefit-icon">💡</div>
                        <h4>Contenu Innovant</h4>
                        <p>Des formations à jour avec les dernières technologies et tendances du marché.</p>
                    </div>
                    <div class="benefit-card">
                        <div class="benefit-icon">🏆</div>
                        <h4>Certifications Reconnues</h4>
                        <p>Obtenez des certifications valorisées par les entreprises du monde entier.</p>
                    </div>
                    <div class="benefit-card">
                        <div class="benefit-icon">👨‍🏫</div>
                        <h4>Experts Qualifiés</h4>
                        <p>Apprenez auprès de professionnels avec des années d'expérience dans leur domaine.</p>
                    </div>
                    <div class="benefit-card">
                        <div class="benefit-icon">🌍</div>
                        <h4>Accès Mondial</h4>
                        <p>Suivez vos formations de n'importe où, à votre propre rythme, 24h/24.</p>
                    </div>
                    <div class="benefit-card">
                        <div class="benefit-icon">🤝</div>
                        <h4>Communauté Active</h4>
                        <p>Connectez-vous avec d'autres apprenants et partagez vos expériences.</p>
                    </div>
                </div>
            </div>

            <!-- Call to Action for Join -->
            <div class="join-cta">
                <div class="join-content">
                    <h3>Prêt à Rejoindre Notre Communauté ?</h3>
                    <p>Transformez votre carrière dès aujourd'hui avec Form'Campus</p>
                    <div class="join-buttons">
                        <a href="inscription.php" class="btn btn-primary btn-large">Commencer Maintenant →</a>
                        <a href="formations.php" class="btn btn-outline btn-large">Explorer les Formations</a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Popular Formations -->
        <section class="formations-section">
            <div class="formations-header">
                <div>
                    <h2>⭐ Formations Populaires</h2>
                    <p style="color: #7f8c8d; margin-top: 5px;">Explorez nos cours les plus populaires et les mieux notés</p>
                </div>
            </div>
            
            <div class="formations-grid">
                <?php
                require_once 'connexion.php';
                
                try {
                    $stmt = $pdo->query("SELECT * FROM formations LIMIT 6");
                    $formations = $stmt->fetchAll(PDO::FETCH_ASSOC);
                    
                    if (count($formations) > 0) {
                        foreach ($formations as $formation) {
                            echo '<div class="formation-item">';
                            echo '<div class="formation-title">📖 ' . htmlspecialchars($formation['titre']) . '</div>';
                            echo '<div class="formation-meta">';
                            echo '<span>📁 ' . htmlspecialchars($formation['categorie']) . '</span>';
                            echo '<span>⏱️ ' . $formation['duree'] . 'h</span>';
                            echo '</div>';
                            echo '<div class="formation-description">' . htmlspecialchars($formation['description']) . '</div>';
                            echo '<div class="formation-footer">';
                            echo '<span class="formation-price">💰 ' . number_format($formation['prix'], 2, ',', '.') . ' dh</span>';
                            echo '<a href="inscription.php?formation=' . $formation['id'] . '" class="btn btn-primary">S\'inscrire →</a>';
                            echo '</div>';
                            echo '</div>';
                        }
                    }
                } catch (PDOException $e) {
                    echo '<p class="message error">Erreur lors du chargement des formations</p>';
                }
                ?>
            </div>
        </section>

        <!-- CTA Section - Transformation Numérique -->
        <section class="cta-section-modern">
            <div class="cta-background">
                <div class="cta-blob cta-blob-1"></div>
                <div class="cta-blob cta-blob-2"></div>
                <div class="cta-blob cta-blob-3"></div>
            </div>

            <div class="cta-container">
                <div class="cta-header">
                    <div class="cta-badge">🚀 Transformation Numérique</div>
                    <h2>Commencez votre Transformation Numérique Dès Maintenant</h2>
                    <p class="cta-subtitle">Rejoignez une communauté mondiale d'apprenants passionnés et transformez votre carrière</p>
                </div>

                <div class="cta-content">
                    <div class="cta-features">
                        <div class="cta-feature-item">
                            <span class="feature-check">✓</span>
                            <div>
                                <h4>Accès Immédiat</h4>
                                <p>Commencez vos cours dès aujourd'hui</p>
                            </div>
                        </div>
                        <div class="cta-feature-item">
                            <span class="feature-check">✓</span>
                            <div>
                                <h4>Certificats Reconnus</h4>
                                <p>Valorisés par les employeurs</p>
                            </div>
                        </div>
                        <div class="cta-feature-item">
                            <span class="feature-check">✓</span>
                            <div>
                                <h4>Mentoring Personnel</h4>
                                <p>Experts à votre service</p>
                            </div>
                        </div>
                        <div class="cta-feature-item">
                            <span class="feature-check">✓</span>
                            <div>
                                <h4>Garantie Satisfait</h4>
                                <p>30 jours pour changer d'avis</p>
                            </div>
                        </div>
                    </div>

                    <div class="cta-actions">
                        <a href="inscription.php" class="btn-cta btn-cta-primary">
                            <span class="btn-icon">✨</span>
                            <span class="btn-text">
                                <span class="btn-title">S'inscrire Maintenant</span>
                                <span class="btn-subtitle">Gratuit pour les 7 premiers jours</span>
                            </span>
                            <span class="btn-arrow">→</span>
                        </a>
                        <a href="formations.php" class="btn-cta btn-cta-secondary">
                            <span class="btn-icon">📚</span>
                            <span class="btn-text">
                                <span class="btn-title">Explorer les Formations</span>
                                <span class="btn-subtitle">Voir tous nos cours</span>
                            </span>
                            <span class="btn-arrow">→</span>
                        </a>
                    </div>
                </div>

                <div class="cta-footer">
                    <p>⭐ Plus de 30,000 étudiants nous font confiance | 🏆 98% de satisfaction | 🔒 Sécurisé et confidentiel</p>
                </div>
            </div>
        </section>

        <!-- Testimonials Section - À la fin -->
        <section class="testimonials-section-premium">
            <div class="testimonials-background">
                <div class="testimonials-blob testimonials-blob-1"></div>
                <div class="testimonials-blob testimonials-blob-2"></div>
                <div class="testimonials-blob testimonials-blob-3"></div>
            </div>

            <div class="testimonials-container">
                <div class="testimonials-header-premium">
                    <div class="testimonials-badge">⭐ Avis de nos Apprenants</div>
                    <h2>Ce que Disent Nos Apprenants</h2>
                    <p>Découvrez comment Form'Campus a transformé la carrière de milliers d'utilisateurs</p>
                </div>
                
                <div class="testimonials-grid-premium">
                    <div class="testimonial-card-premium">
                        <div class="testimonial-header-card">
                            <div class="user-avatar-premium" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); display: flex; align-items: center; justify-content: center; font-size: 32px;">👨‍💼</div>
                            <div class="user-info-card">
                                <h4 class="user-name-card">Jean Dupont</h4>
                                <p class="user-role-card">Développeur Full Stack</p>
                            </div>
                        </div>
                        <div class="testimonial-stars-premium">⭐⭐⭐⭐⭐ 5/5</div>
                        <p class="testimonial-text-premium">"Form'Campus m'a permis d'acquérir les compétences nécessaires pour obtenir une promotion. Les cours sont excellents et les instructeurs très accessibles!"</p>
                        <div class="testimonial-footer-card">
                            <span class="verified-badge">✓ Avis vérifié</span>
                        </div>
                    </div>

                    <div class="testimonial-card-premium featured-card">
                        <div class="featured-badge">★ Avis en Vedette</div>
                        <div class="testimonial-header-card">
                            <div class="user-avatar-premium" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); display: flex; align-items: center; justify-content: center; font-size: 32px;">👩‍💻</div>
                            <div class="user-info-card">
                                <h4 class="user-name-card">Marie Laurent</h4>
                                <p class="user-role-card">Chef de Projet Digital</p>
                            </div>
                        </div>
                        <div class="testimonial-stars-premium">⭐⭐⭐⭐⭐ 5/5</div>
                        <p class="testimonial-text-premium">"Incroyable plateforme! J'ai pu changer de carrière complètement grâce à ces formations de qualité. Tout le monde devrait essayer!"</p>
                        <div class="testimonial-footer-card">
                            <span class="verified-badge">✓ Avis vérifié</span>
                        </div>
                    </div>

                    <div class="testimonial-card-premium">
                        <div class="testimonial-header-card">
                            <div class="user-avatar-premium" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); display: flex; align-items: center; justify-content: center; font-size: 32px;">👨‍🎓</div>
                            <div class="user-info-card">
                                <h4 class="user-name-card">Ahmed Hassan</h4>
                                <p class="user-role-card">Consultant Cloud</p>
                            </div>
                        </div>
                        <div class="testimonial-stars-premium">⭐⭐⭐⭐⭐ 5/5</div>
                        <p class="testimonial-text-premium">"Les certifications de Form'Campus sont reconnues par les entreprises. J'ai reçu 3 offres d'emploi après avoir terminé mes cours!"</p>
                        <div class="testimonial-footer-card">
                            <span class="verified-badge">✓ Avis vérifié</span>
                        </div>
                    </div>

                    <div class="testimonial-card-premium">
                        <div class="testimonial-header-card">
                            <div class="user-avatar-premium" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); display: flex; align-items: center; justify-content: center; font-size: 32px;">👩‍🚀</div>
                            <div class="user-info-card">
                                <h4 class="user-name-card">Sophie Bernard</h4>
                                <p class="user-role-card">Architecte Système</p>
                            </div>
                        </div>
                        <div class="testimonial-stars-premium">⭐⭐⭐⭐⭐ 5/5</div>
                        <p class="testimonial-text-premium">"Support client impressionnant et contenu à jour. Form'Campus est devenue ma plateforme de formation préférée pour rester à jour."</p>
                        <div class="testimonial-footer-card">
                            <span class="verified-badge">✓ Avis vérifié</span>
                        </div>
                    </div>

                    <div class="testimonial-card-premium">
                        <div class="testimonial-header-card">
                            <div class="user-avatar-premium" style="background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); display: flex; align-items: center; justify-content: center; font-size: 32px;">👨‍🔧</div>
                            <div class="user-info-card">
                                <h4 class="user-name-card">Pierre Martin</h4>
                                <p class="user-role-card">Ingénieur DevOps</p>
                            </div>
                        </div>
                        <div class="testimonial-stars-premium">⭐⭐⭐⭐⭐ 5/5</div>
                        <p class="testimonial-text-premium">"Excellent rapport qualité-prix. Les projets pratiques m'ont permis de constituer un vrai portfolio professionnel."</p>
                        <div class="testimonial-footer-card">
                            <span class="verified-badge">✓ Avis vérifié</span>
                        </div>
                    </div>

                    <div class="testimonial-card-premium">
                        <div class="testimonial-header-card">
                            <div class="user-avatar-premium" style="background: linear-gradient(135deg, #ff9a56 0%, #ff6a88 100%); display: flex; align-items: center; justify-content: center; font-size: 32px;">👩‍💼</div>
                            <div class="user-info-card">
                                <h4 class="user-name-card">Isabelle Cuvier</h4>
                                <p class="user-role-card">Spécialiste Cybersécurité</p>
                            </div>
                        </div>
                        <div class="testimonial-stars-premium">⭐⭐⭐⭐⭐ 5/5</div>
                        <p class="testimonial-text-premium">"Communauté très active et entraide entre apprenants. C'est vraiment un plus pour progresser rapidement et partager l'expérience."</p>
                        <div class="testimonial-footer-card">
                            <span class="verified-badge">✓ Avis vérifié</span>
                        </div>
                    </div>
                </div>

                <div class="testimonials-footer-section">
                    <h3>Rejoignez des Milliers d'Apprenants Satisfaits</h3>
                    <div class="testimonials-stats">
                        <div class="testi-stat">
                            <span class="testi-stat-number">30K+</span>
                            <span class="testi-stat-label">Apprenants heureux</span>
                        </div>
                        <div class="testi-stat">
                            <span class="testi-stat-number">98%</span>
                            <span class="testi-stat-label">Taux de satisfaction</span>
                        </div>
                        <div class="testi-stat">
                            <span class="testi-stat-number">4.9/5</span>
                            <span class="testi-stat-label">Note moyenne</span>
                        </div>
                    </div>
                    <a href="inscription.php" class="btn-testimonials">Commencer Votre Parcours →</a>
                </div>
            </div>
        </section>
    </main>

    <footer>
        <div class="footer-container">
            <div class="footer-column">
                <h4>🎓 Navigation</h4>
                <a href="index_modern.php">Accueil</a>
                <a href="formations.php">Formations</a>
                <a href="inscription.php">S'inscrire</a>
                <a href="login.php">Connexion Admin</a>
            </div>
            <div class="footer-column">
                <h4>🔗 Ressources</h4>
                <a href="formations.php">Tous les cours</a>
                <a href="index_modern.php">À Propos</a>
            
            </div>
            <div class="footer-column">
                <h4>� Compte</h4>
                <a href="login.php">Connexion Admin</a>
                <a href="inscription.php">Nouvelle Inscription</a>
                
            </div>
            <div class="footer-column">
                <h4>📞 Support</h4>
                <a href="mailto:contact@formcampus.fr">FormCampus@gmail.com</a>
                <a href="tel:+33123456789">+212 7 66 69 32 04 </a>
                <a href="#">Chat Support 24/7</a>
                <div class="social-icons-support" style="margin-top: 20px; padding-top: 20px; border-top: 1px solid rgba(102, 126, 234, 0.2);">
                    <h4 style="margin-right: 20px; white-space: nowrap;">SUIVEZ-NOUS</h4>
                    <div style="display: flex; gap: 15px; flex-wrap: nowrap; align-items: center;">
                        <a href="https://www.instagram.com/formcampus?igsh=OG1hanV1Y2tkbXBt" class="social-icon instagram" target="_blank" aria-label="Instagram">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="30" height="30">
    <path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/>
  </svg>  
</a>
                        <a href="https://www.tiktok.com/@formcampus?_r=1&_t=ZS-92WGsd4cgmO" class="social-icon tiktok" target="_blank" aria-label="TikTok">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="30" height="30">
    <path d="M448,209.91a210.06,210.06,0,0,1-122.77-39.25V349.38A162.55,162.55,0,1,1,185,188.31V278.2a74.62,74.62,0,1,0,52.23,71.18V0l88,0a121.18,121.18,0,0,0,1.86,22.17h0A122.18,122.18,0,0,0,381,102.39a121.43,121.43,0,0,0,67,20.14Z"/>
  </svg>
</a>
                        <a href="https://www.facebook.com/share/1AMATRhj9b/" class="social-icon facebook" target="_blank" aria-label="Facebook">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512" width="30" height="30">
    <path d="M504 256C504 119 393 8 256 8S8 119 8 256c0 123.78 90.69 226.38 209.25 245V327.69h-61.77V256h61.77v-54.64c0-61 36.35-94.61 91.85-94.61 26.58 0 54.47 4.75 54.47 4.75v59.86h-30.68c-30.22 0-39.65 18.76-39.65 38v46.64h67.54l-10.8 71.69h-56.74V501C413.31 482.38 504 379.78 504 256z"/>
  </svg>
</a>
                        <a href="https://www.linkedin.com/company/form-campus/" class="social-icon linkedin" target="_blank" aria-label="LinkedIn">
  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 448 512" width="30" height="30">
    <path d="M100.28 448H7.4V148.9h92.88zM53.79 108.1C24.09 108.1 0 83.5 0 53.8a53.79 53.79 0 0 1 107.58 0c0 29.7-24.1 54.3-53.79 54.3zM447.9 448h-92.68V302.4c0-34.7-.7-79.2-48.29-79.2-48.29 0-55.69 37.7-55.69 76.7V448h-92.78V148.9h89.08v40.8h1.3c12.4-23.5 42.69-48.3 87.88-48.3 94 0 111.28 61.9 111.28 142.3V448z"/>
  </svg>
</a>
                    </div>
                </div>   
            </div>
        </div>

        <nav>
            <a href="index_modern.php">Accueil</a>
            <a href="formations.php">Formations</a>
            <a href="inscription.php">S'inscrire</a>
            <a href="login.php">Admin</a>
            <a href="logout.php">Deconnexion</a>
        </nav>

        <div class="footer-bottom">
            <div style="display: flex; justify-content: space-between; align-items: center; width: 100%; gap: 20px; flex-wrap: wrap;">
                <p>&copy; 2025 <strong>Form'Campus</strong>. Tous droits réservés. | 
                    <a href="#">Politique de Confidentialité</a> | 
                    <a href="#">Conditions d'utilisation</a> | 
                    <a href="#">Mentions Légales</a>
                </p>
            </div>
        </div>
    </footer>

    <script src="js/validation.js"></script>
</body>
</html>