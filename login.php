<?php
session_start();
require_once 'config.php';

// Vérifier si l'utilisateur est déjà connecté
if (isset($_SESSION['user_id'])) {
    // Rediriger vers la page demandée ou l'accueil
    $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';
    if ($redirect === 'reservation') {
        header("Location: index.php");
    } else {
        header("Location: $redirect");
    }
    exit();
}

$error = '';
$success = '';

// Traitement de l'inscription
if (isset($_POST['register'])) {
    $nom = htmlspecialchars($_POST['nom']);
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    if (empty($nom) || empty($email) || empty($password)) {
        $error = "Tous les champs sont obligatoires !";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Email invalide !";
    } elseif (strlen($password) < 6) {
        $error = "Le mot de passe doit contenir au moins 6 caractères !";
    } elseif ($password !== $confirm_password) {
        $error = "Les mots de passe ne correspondent pas !";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        
        if ($stmt->rowCount() > 0) {
            $error = "Cet email est déjà utilisé !";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (nom, email, password, date_inscription) VALUES (:nom, :email, :password, NOW())");
            
            if ($stmt->execute([':nom' => $nom, ':email' => $email, ':password' => $hashed_password])) {
                $success = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
            } else {
                $error = "Erreur lors de l'inscription !";
            }
        }
    }
}

// Traitement de la connexion
if (isset($_POST['login'])) {
    $email = htmlspecialchars($_POST['email']);
    $password = $_POST['password'];
    
    if (empty($email) || empty($password)) {
        $error = "Veuillez remplir tous les champs !";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_nom'] = $user['nom'];
            $_SESSION['user_email'] = $user['email'];
            
            // Rediriger vers la page demandée
            $redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';
            if ($redirect === 'reservation') {
                header("Location: index.php");
            } else {
                header("Location: $redirect");
            }
            exit();
        } else {
            $error = "Email ou mot de passe incorrect !";
        }
    }
}

$redirect_url = isset($_GET['redirect']) ? $_GET['redirect'] : '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion - VoyageLux</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .auth-container {
            min-height: calc(100vh - 200px);
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 20px;
        }
        
        .auth-card {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
            width: 100%;
            max-width: 450px;
            overflow: hidden;
        }
        
        .auth-tabs {
            display: flex;
            border-bottom: 2px solid #eee;
        }
        
        .tab-btn {
            flex: 1;
            padding: 15px;
            border: none;
            background: none;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            color: #666;
        }
        
        .tab-btn.active {
            color: #0066cc;
            border-bottom: 2px solid #0066cc;
            margin-bottom: -2px;
        }
        
        .auth-form {
            padding: 30px;
            display: none;
        }
        
        .auth-form.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .auth-form h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #333;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #555;
        }
        
        .form-group input {
            width: 100%;
            padding: 12px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 14px;
            transition: border-color 0.3s;
        }
        
        .form-group input:focus {
            outline: none;
            border-color: #0066cc;
        }
        
        .btn-auth {
            width: 100%;
            padding: 12px;
            background: #0066cc;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.3s;
        }
        
        .btn-auth:hover {
            background: #0052a3;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
        }
        
        .back-home {
            text-align: center;
            margin-top: 20px;
        }
        
        .back-home a {
            color: #666;
            text-decoration: none;
            font-size: 14px;
        }
        
        .back-home a:hover {
            color: #0066cc;
        }
        
        .password-hint {
            font-size: 12px;
            color: #999;
            margin-top: 5px;
        }
        
        .redirect-message {
            background: #e3f2fd;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            text-align: center;
            font-size: 14px;
            color: #0066cc;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="navbar">
                <div class="logo">
                    <a href="index.php" style="text-decoration: none;">
                        <h1>✈️ VoyageLux</h1>
                    </a>
                </div>
                <button class="hamburger" id="hamburger">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <nav class="nav" id="nav">
                    <a href="index.php">Accueil</a>
                    <a href="index.php#destinations">Destinations</a>
                    <a href="index.php#offres">Offres Spéciales</a>
                    <a href="index.php#contact">Contact</a>
                    <a href="login.php">Connexion</a>
                </nav>
                <button class="btn-reserver" id="btnReserver">Réserver</button>
            </div>
        </div>
    </header>

    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-tabs">
                <button class="tab-btn active" onclick="showTab('login')">🔐 Connexion</button>
                <button class="tab-btn" onclick="showTab('register')">📝 Inscription</button>
            </div>
            
            <?php if ($redirect_url === 'reservation'): ?>
                <div class="redirect-message">
                    🔑 Veuillez vous connecter pour effectuer une réservation
                </div>
            <?php endif; ?>
            
            <!-- Formulaire de connexion -->
            <div id="login-form" class="auth-form active">
                <h2>Bienvenue sur VoyageLux</h2>
                <?php if ($error && !isset($_POST['register'])): ?>
                    <div class="alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div class="alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect_url); ?>">
                    <div class="form-group">
                        <label>📧 Email</label>
                        <input type="email" name="email" required placeholder="exemple@email.com">
                    </div>
                    <div class="form-group">
                        <label>🔒 Mot de passe</label>
                        <input type="password" name="password" required placeholder="Votre mot de passe">
                    </div>
                    <button type="submit" name="login" class="btn-auth">Se connecter</button>
                </form>
                <div class="back-home">
                    <a href="index.php">← Retour à l'accueil</a>
                </div>
            </div>
            
            <!-- Formulaire d'inscription -->
            <div id="register-form" class="auth-form">
                <h2>Créer mon compte</h2>
                <?php if ($error && isset($_POST['register'])): ?>
                    <div class="alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <form method="POST" action="">
                    <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect_url); ?>">
                    <div class="form-group">
                        <label>👤 Nom complet</label>
                        <input type="text" name="nom" required placeholder="Jean Dupont">
                    </div>
                    <div class="form-group">
                        <label>📧 Email</label>
                        <input type="email" name="email" required placeholder="jean@email.com">
                    </div>
                    <div class="form-group">
                        <label>🔒 Mot de passe</label>
                        <input type="password" name="password" required placeholder="Au moins 6 caractères">
                        <div class="password-hint">Minimum 6 caractères</div>
                    </div>
                    <div class="form-group">
                        <label>🔒 Confirmer le mot de passe</label>
                        <input type="password" name="confirm_password" required placeholder="Retapez votre mot de passe">
                    </div>
                    <button type="submit" name="register" class="btn-auth">S'inscrire</button>
                </form>
                <div class="back-home">
                    <a href="index.php">← Retour à l'accueil</a>
                </div>
            </div>
        </div>
    </div>

    <script>
        const hamburger = document.getElementById("hamburger");
        const nav = document.getElementById("nav");

        if (hamburger) {
            hamburger.addEventListener("click", () => {
                nav.classList.toggle("active");
            });
        }

        function showTab(tab) {
            const loginForm = document.getElementById('login-form');
            const registerForm = document.getElementById('register-form');
            const tabs = document.querySelectorAll('.tab-btn');
            
            if (tab === 'login') {
                loginForm.classList.add('active');
                registerForm.classList.remove('active');
                tabs[0].classList.add('active');
                tabs[1].classList.remove('active');
            } else {
                loginForm.classList.remove('active');
                registerForm.classList.add('active');
                tabs[0].classList.remove('active');
                tabs[1].classList.add('active');
            }
        }

        const btnReserver = document.getElementById("btnReserver");
        if (btnReserver) {
            btnReserver.addEventListener("click", () => {
                window.location.href = "index.php#destinations";
            });
        }
    </script>
</body>
</html>