<?php
session_start();
require_once 'config.php';

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Récupérer les réservations de l'utilisateur
$stmt = $pdo->prepare("SELECT r.*, d.pays as dest_pays, d.ville as dest_ville 
                       FROM reservations r 
                       LEFT JOIN destinations d ON r.destination_id = d.id 
                       WHERE r.email_client = :email 
                       ORDER BY r.date_reservation DESC");
$stmt->execute([':email' => $_SESSION['user_email']]);
$reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon compte - VoyageLux</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .compte-container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 20px;
        }
        
        .welcome-card {
            background: linear-gradient(135deg, #0066cc 0%, #00a8e8 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }
        
        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            padding: 8px 20px;
            border-radius: 25px;
            text-decoration: none;
            float: right;
        }
        
        .section-title {
            font-size: 24px;
            margin-bottom: 20px;
            color: #333;
        }
        
        .reservations-table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .reservations-table th {
            background: #f5f5f5;
            padding: 15px;
            text-align: left;
        }
        
        .reservations-table td {
            padding: 15px;
            border-bottom: 1px solid #eee;
        }
        
        .empty-state {
            text-align: center;
            padding: 60px;
            background: white;
            border-radius: 10px;
        }
        
        @media (max-width: 768px) {
            .reservations-table {
                font-size: 12px;
            }
            .reservations-table th, .reservations-table td {
                padding: 8px;
            }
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
                <nav class="nav">
                    <a href="index.php">Accueil</a>
                    <a href="index.php#destinations">Destinations</a>
                    <a href="index.php#contact">Contact</a>
                    <a href="compte.php">Mon compte</a>
                </nav>
            </div>
        </div>
    </header>

    <div class="compte-container">
        <div class="welcome-card">
            <a href="logout.php" class="logout-btn">Déconnexion</a>
            <h2>👋 Bonjour, <?php echo htmlspecialchars($_SESSION['user_nom']); ?></h2>
            <p>Bienvenue sur votre espace client VoyageLux</p>
        </div>
        
        <h3 class="section-title">📋 Mes réservations</h3>
        
        <?php if (count($reservations) > 0): ?>
            <table class="reservations-table">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Destination</th>
                        <th>Date départ</th>
                        <th>Date retour</th>
                        <th>Personnes</th>
                        <th>Date réservation</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($reservations as $r): ?>
                    <tr>
                        <td>#<?php echo $r['id']; ?></td>
                        <td>
                            <?php 
                            if ($r['dest_ville']) {
                                echo htmlspecialchars($r['dest_pays'] . ' - ' . $r['dest_ville']);
                            } else {
                                echo htmlspecialchars($r['destination_pays'] ?? '-');
                            }
                            ?>
                        </td>
                        <td><?php echo date('d/m/Y', strtotime($r['date_depart'])); ?></td>
                        <td><?php echo date('d/m/Y', strtotime($r['date_retour'])); ?></td>
                        <td><?php echo $r['nombre_personnes'] ?? '1'; ?></td>
                        <td><?php echo date('d/m/Y', strtotime($r['date_reservation'])); ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <p>🎫 Vous n'avez pas encore de réservation.</p>
                <a href="index.php#destinations" class="btn-primary" style="display: inline-block; margin-top: 20px;">Découvrir nos destinations</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>