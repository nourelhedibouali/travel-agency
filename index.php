<?php
// 1. Connexion à la base de données
require_once 'config.php';

try {
    // 2. Récupération des destinations depuis MySQL (triées par pays puis ville)
    $query = $pdo->query("SELECT * FROM destinations ORDER BY pays, ville");
    $destinations = $query->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    die("Erreur de base de données : " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VoyageLux - Voyages & Aventures Premium</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* Styles supplémentaires pour les images flottantes */
        .hero-images {
            display: flex;
            gap: 20px;
            justify-content: center;
            margin-top: 40px;
            flex-wrap: wrap;
        }
        
        .hero-img {
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background-size: cover !important;
            background-position: center !important;
            background-repeat: no-repeat !important;
            animation: float 3s ease-in-out infinite;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .hero-img-1 { animation-delay: 0s; }
        .hero-img-2 { animation-delay: 0.5s; }
        .hero-img-3 { animation-delay: 1s; }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
            100% { transform: translateY(0px); }
        }
        
        .hero {
            padding: 80px 0;
            text-align: center;
        }
        
        .hero-content {
            max-width: 800px;
            margin: 0 auto;
        }
        
        /* Style pour les champs de date */
        input[type="date"] {
            cursor: pointer;
        }
        
        input[type="date"]::-webkit-calendar-picker-indicator {
            cursor: pointer;
            padding: 5px;
        }
        
        /* Style pour le select des destinations */
        select option {
            padding: 10px;
        }
        
        select optgroup {
            font-weight: bold;
            color: #0066cc;
        }
        
        @media (max-width: 768px) {
            .hero-img {
                width: 120px;
                height: 120px;
            }
            .hero-images {
                gap: 15px;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        
        <div class="container">
            <div class="navbar">
                <div class="logo"><h1>✈️ VoyageLux</h1></div>
                <button class="hamburger" id="hamburger"><span></span><span></span><span></span></button>
                <nav class="nav" id="nav">
                    <a href="#hero">Accueil</a>
                    <a href="#destinations">Destinations</a>
                    <a href="#offres">Offres Spéciales</a>
                    <a href="#contact">Contact</a>
                </nav>
                <button class="btn-reserver" id="btnReserver">Réserver</button>
            </div>
        </div>
    </header>

    <section id="hero" class="hero">
        <div class="hero-content">
            <h2 class="hero-title">Découvrez le Monde</h2>
            <p class="hero-subtitle">Des voyages inoubliables vous attendent. Explorez des destinations extraordinaires.</p>
            <button class="btn-primary hero-btn" onclick="document.getElementById('destinations').scrollIntoView();">Explorer les Destinations</button>
        </div>
        <div class="hero-images">
            <div class="hero-img hero-img-1" style="background: url('https://images.unsplash.com/photo-1502602898657-3e91760cbb34?w=400&h=400&fit=crop');"></div>
            <div class="hero-img hero-img-2" style="background: url('https://images.unsplash.com/photo-1523906834658-6e24ef2386f9?w=400&h=400&fit=crop');"></div>
            <div class="hero-img hero-img-3" style="background: url('https://images.unsplash.com/photo-1533105079780-92b9be482077?w=400&h=400&fit=crop');"></div>
        </div>
    </section>

    <section id="destinations" class="destinations">
        <div class="container">
            <h2 class="section-title">Nos Destinations Populaires</h2>
            <div class="destinations-grid">
                <?php foreach ($destinations as $d): ?>
                <div class="destination-card">
                    <div class="card-image" style="background: <?php echo $d['image_style']; ?> center/cover no-repeat; height: 250px; width: 100%;"></div>
                    
                    <div class="card-content">
                        <h3><?php echo htmlspecialchars($d['ville']) . " - " . htmlspecialchars($d['pays']); ?></h3>
                        <p><?php echo htmlspecialchars($d['description']); ?></p>
                        <div class="card-price">À partir de <span><?php echo number_format($d['prix'], 0, ',', ' '); ?> €</span>/jour</div>
                        <button class="btn-secondary btn-reserve-dest" data-id="<?php echo $d['id']; ?>" data-pays="<?php echo htmlspecialchars($d['pays']); ?>" data-ville="<?php echo htmlspecialchars($d['ville']); ?>" data-prix="<?php echo $d['prix']; ?>">Réserver</button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section id="contact" class="contact">
        <div class="container">
            <h2 class="section-title">Contactez-Nous</h2>
            <div class="contact-wrapper">
                <div class="contact-info">
                    <h3>Nous Sommes Là Pour Vous</h3>
                    <div class="contact-details">
                        <p><strong>Téléphone:</strong> +21693962318</p>
                        <p><strong>Email:</strong> info@voyagelux.com</p>
                    </div>
                </div>
                <form class="contact-form" action="traitement.php" method="POST">
                    <input type="text" name="nom" placeholder="Votre nom" required>
                    <input type="email" name="email" placeholder="Votre email" required>
                    <textarea name="message" placeholder="Votre message" rows="5" required></textarea>
                    <button type="submit" class="btn-primary">Envoyer le Message</button>
                </form>
            </div>
        </div>
    </section>

    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; <?php echo date('Y'); ?> VoyageLux. Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    <!-- Modal de réservation avec TOUTES les destinations -->
    <div id="modalReservation" class="modal">
        <div class="modal-content">
            <button class="modal-close" id="modalClose">&times;</button>
            <h2>Réserver Votre Voyage</h2>
            <form id="formReservation" action="reservation.php" method="POST">
                <input type="hidden" name="destination_id" id="destination_id">
                
                <div class="form-row">
                    <input type="text" name="nom_client" placeholder="Nom complet" required>
                    <input type="email" name="email_client" placeholder="Email" required>
                </div>
                
                <div class="form-row">
                    <select name="destination_select" id="destination_select" required size="1">
                        <option value="">-- Sélectionnez une destination --</option>
                        <?php 
                        $current_pays = '';
                        foreach ($destinations as $d): 
                            if ($current_pays != $d['pays']):
                                if ($current_pays != ''): ?>
                                    </optgroup>
                                <?php endif; ?>
                                <optgroup label="🌍 <?php echo htmlspecialchars($d['pays']); ?>">
                                <?php $current_pays = $d['pays']; 
                            endif; ?>
                            <option value="<?php echo $d['id']; ?>" data-pays="<?php echo htmlspecialchars($d['pays']); ?>" data-ville="<?php echo htmlspecialchars($d['ville']); ?>" data-prix="<?php echo $d['prix']; ?>">
                                &nbsp;&nbsp;✈️ <?php echo htmlspecialchars($d['ville']); ?> - <?php echo number_format($d['prix'], 0, ',', ' '); ?> €/jour
                            </option>
                        <?php endforeach; ?>
                        </optgroup>
                    </select>
                </div>
                
                <div class="form-row">
                    <input type="date" name="date_depart" id="date_depart" required>
                    <input type="date" name="date_retour" id="date_retour" required>
                </div>
                
                <div class="form-row">
                    <input type="number" name="nombre_personnes" id="nombre_personnes" placeholder="Nombre de personnes" min="1" value="1" required>
                </div>
                
                <div class="form-row">
                    <textarea name="message_special" placeholder="Message spécial (optionnel)" rows="2"></textarea>
                </div>
                
                <div class="form-row" id="info_voyage" style="font-size: 14px; color: #666; text-align: center; padding: 10px; background: #f5f5f5; border-radius: 8px;"></div>
                
                <button type="submit" class="btn-primary" style="width:100%">✅ Confirmer la Réservation</button>
            </form>
        </div>
    </div>

    <script>
        // Gestion de la modale
        const modal = document.getElementById('modalReservation');
        const btnReserver = document.getElementById('btnReserver');
        const modalClose = document.getElementById('modalClose');
        const destinationSelect = document.getElementById('destination_select');
        const destinationIdHidden = document.getElementById('destination_id');
        const dateDepart = document.getElementById('date_depart');
        const dateRetour = document.getElementById('date_retour');
        const nombrePersonnes = document.getElementById('nombre_personnes');
        const infoVoyage = document.getElementById('info_voyage');

        // Ouvrir modale
        function openModal(destinationId = null) {
            modal.style.display = 'flex';
            document.body.style.overflow = 'hidden';
            if (destinationId) {
                destinationSelect.value = destinationId;
                mettreAJourDestination();
            }
        }

        function closeModal() {
            modal.style.display = 'none';
            document.body.style.overflow = 'auto';
            // Réinitialiser le formulaire
            document.getElementById('formReservation').reset();
            infoVoyage.innerHTML = '';
        }

        // Mettre à jour la destination sélectionnée
        function mettreAJourDestination() {
            const selectedOption = destinationSelect.options[destinationSelect.selectedIndex];
            if (selectedOption && selectedOption.value) {
                destinationIdHidden.value = selectedOption.value;
                calculerInfoVoyage();
            } else {
                destinationIdHidden.value = '';
                infoVoyage.innerHTML = '';
            }
        }

        // Calculer les informations du voyage
        function calculerInfoVoyage() {
            const selectedOption = destinationSelect.options[destinationSelect.selectedIndex];
            const personnes = parseInt(nombrePersonnes.value) || 1;
            
            if (selectedOption && selectedOption.value && dateDepart.value && dateRetour.value) {
                const pays = selectedOption.dataset.pays;
                const ville = selectedOption.dataset.ville;
                const prixUnitaire = parseFloat(selectedOption.dataset.prix);
                const depart = new Date(dateDepart.value);
                const retour = new Date(dateRetour.value);
                const aujourdhui = new Date();
                aujourdhui.setHours(0, 0, 0, 0);
                
                if (depart < aujourdhui) {
                    infoVoyage.innerHTML = `⚠️ La date de départ ne peut pas être dans le passé`;
                    infoVoyage.style.color = '#e74c3c';
                    infoVoyage.style.backgroundColor = '#ffeaea';
                    return;
                }
                
                if (retour > depart) {
                    const diffTime = Math.abs(retour - depart);
                    const nbJours = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
                    const prixTotal = prixUnitaire * personnes * nbJours;
                    
                    infoVoyage.innerHTML = `
                        <strong>✈️ ${pays} - ${ville}</strong><br>
                        📅 Séjour : ${nbJours} jour(s) / ${nbJours} nuit(s)<br>
                        👥 ${personnes} personne(s)<br>
                        💰 Prix total : <strong style="color:#0066cc; font-size:18px;">${prixTotal.toLocaleString('fr-FR')} €</strong>
                    `;
                    infoVoyage.style.color = '#333';
                    infoVoyage.style.backgroundColor = '#e8f5e9';
                } else if (retour === depart) {
                    infoVoyage.innerHTML = `⚠️ La date de retour doit être après la date de départ (séjour minimum 1 nuit)`;
                    infoVoyage.style.color = '#e74c3c';
                    infoVoyage.style.backgroundColor = '#ffeaea';
                } else if (retour < depart) {
                    infoVoyage.innerHTML = `⚠️ La date de retour ne peut pas être avant la date de départ`;
                    infoVoyage.style.color = '#e74c3c';
                    infoVoyage.style.backgroundColor = '#ffeaea';
                }
            } else if (selectedOption && selectedOption.value) {
                const pays = selectedOption.dataset.pays;
                const ville = selectedOption.dataset.ville;
                infoVoyage.innerHTML = `✈️ Destination : ${pays} - ${ville}<br>📅 Veuillez sélectionner vos dates de séjour`;
                infoVoyage.style.color = '#666';
                infoVoyage.style.backgroundColor = '#f5f5f5';
            } else {
                infoVoyage.innerHTML = '';
            }
        }

        // Événements
        if (btnReserver) btnReserver.onclick = () => openModal();
        if (modalClose) modalClose.onclick = closeModal;
        
        window.onclick = function(event) {
            if (event.target === modal) closeModal();
        }
        
        if (destinationSelect) {
            destinationSelect.addEventListener('change', mettreAJourDestination);
        }
        
        if (dateDepart) dateDepart.addEventListener('change', calculerInfoVoyage);
        if (dateRetour) dateRetour.addEventListener('change', calculerInfoVoyage);
        if (nombrePersonnes) nombrePersonnes.addEventListener('input', calculerInfoVoyage);
        
        // Boutons "Réserver" sur chaque carte destination
        document.querySelectorAll('.btn-reserve-dest').forEach(btn => {
            btn.addEventListener('click', function() {
                const destId = this.getAttribute('data-id');
                openModal(destId);
            });
        });
        
        // Fermer avec la touche Echap
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modal.style.display === 'flex') {
                closeModal();
            }
        });
        
        // Validation avant soumission
        document.getElementById('formReservation').addEventListener('submit', function(e) {
            const destinationId = document.getElementById('destination_id').value;
            const nom = document.querySelector('input[name="nom_client"]').value;
            const email = document.querySelector('input[name="email_client"]').value;
            const dateDepart = document.querySelector('input[name="date_depart"]').value;
            const dateRetour = document.querySelector('input[name="date_retour"]').value;
            
            if (!destinationId) {
                e.preventDefault();
                alert('❌ Veuillez sélectionner une destination');
                return false;
            }
            
            if (!nom || !email) {
                e.preventDefault();
                alert('❌ Veuillez remplir vos coordonnées');
                return false;
            }
            
            if (!dateDepart || !dateRetour) {
                e.preventDefault();
                alert('❌ Veuillez sélectionner les dates de votre séjour');
                return false;
            }
            
            return true;
        });
    </script>
    <script src="script.js"></script>
</body>
</html>