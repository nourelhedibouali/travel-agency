// Navigation Menu Toggle
const hamburger = document.getElementById("hamburger");
const nav = document.getElementById("nav");

if (hamburger) {
    hamburger.addEventListener("click", () => {
        nav.classList.toggle("active");
    });
}

// Close menu when clicking on a link
const navLinks = document.querySelectorAll(".nav a");
navLinks.forEach((link) => {
    link.addEventListener("click", () => {
        nav.classList.remove("active");
    });
});

// Modal Reservation Elements
const modal = document.getElementById("modalReservation");
const btnReserver = document.getElementById("btnReserver");
const heroBtnReserver = document.querySelector(".hero-btn");
const modalClose = document.getElementById("modalClose");
const formReservation = document.getElementById("formReservation");

// Vérifier si l'utilisateur est connecté via AJAX
function checkLoginStatus() {
    return fetch('check_login.php')
        .then(response => response.json())
        .then(data => data.logged_in);
}

// Open Modal (avec vérification de connexion)
async function openModal(destinationId = null) {
    // Vérifier si l'utilisateur est connecté
    const isLoggedIn = await checkLoginStatus();
    
    if (!isLoggedIn) {
        // Rediriger vers la page de connexion avec retour
        window.location.href = 'login.php?redirect=reservation';
        return;
    }
    
    // Si connecté, ouvrir la modale
    modal.style.display = "flex";
    document.body.style.overflow = "hidden";
    
    if (destinationId) {
        const destinationSelect = document.getElementById('destination_select');
        if (destinationSelect) {
            destinationSelect.value = destinationId;
            mettreAJourDestination();
        }
    }
}

// Fermer la modale
function closeModal() {
    modal.style.display = "none";
    document.body.style.overflow = "auto";
}

// Event Listeners pour l'ouverture
if (btnReserver) btnReserver.addEventListener("click", () => openModal());
if (heroBtnReserver) heroBtnReserver.addEventListener("click", () => openModal());

// Event Listener pour la fermeture
if (modalClose) {
    modalClose.addEventListener("click", (e) => {
        e.preventDefault();
        closeModal();
    });
}

// Close modal when clicking outside
window.addEventListener("click", (e) => {
    if (e.target === modal) {
        closeModal();
    }
});

// Fermer avec la touche Echap
document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && modal.style.display === "flex") {
        closeModal();
    }
});

// Form Submission (Réservation avec AJAX)
if (formReservation) {
    formReservation.addEventListener("submit", async (e) => {
        e.preventDefault();
        
        // Vérifier à nouveau la connexion avant soumission
        const isLoggedIn = await checkLoginStatus();
        if (!isLoggedIn) {
            window.location.href = 'login.php?redirect=reservation';
            return;
        }
        
        const formData = new FormData(formReservation);
        
        try {
            const response = await fetch('reservation.php', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            
            const result = await response.json();
            
            if (result.success) {
                alert('✅ ' + result.message);
                closeModal();
                formReservation.reset();
            } else {
                if (result.errors) {
                    alert('❌ Erreurs :\n' + result.errors.join('\n'));
                } else {
                    alert('❌ Erreur : ' + result.message);
                }
            }
        } catch (error) {
            alert('❌ Erreur réseau : ' + error.message);
        }
    });
}

// Contact Form
const contactForm = document.querySelector(".contact-form");
if (contactForm) {
    contactForm.addEventListener("submit", (e) => {
        e.preventDefault();
        alert("✅ Merci pour votre message !");
        contactForm.reset();
    });
}

// Smooth Scroll for Navigation Links
document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
    anchor.addEventListener("click", function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute("href"));
        if (target) {
            target.scrollIntoView({
                behavior: "smooth",
                block: "start",
            });
        }
    });
});

// Add Active Class to Current Section on Scroll
window.addEventListener("scroll", () => {
    let current = "";
    const sections = document.querySelectorAll("section");

    sections.forEach((section) => {
        const sectionTop = section.offsetTop;
        const sectionHeight = section.clientHeight;
        if (pageYOffset >= sectionTop - 200) {
            current = section.getAttribute("id");
        }
    });

    navLinks.forEach((link) => {
        link.classList.remove("active");
        if (link.getAttribute("href").slice(1) === current) {
            link.classList.add("active");
        }
    });
});

// Fonction pour mettre à jour la destination (si existe)
function mettreAJourDestination() {
    const destinationSelect = document.getElementById('destination_select');
    const destinationIdHidden = document.getElementById('destination_id');
    if (destinationSelect && destinationIdHidden) {
        const selectedOption = destinationSelect.options[destinationSelect.selectedIndex];
        if (selectedOption && selectedOption.value) {
            destinationIdHidden.value = selectedOption.value;
        }
    }
}