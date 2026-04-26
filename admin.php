<?php
session_start();
require_once 'config.php';

// Simple authentification admin (mot de passe par défaut)
$admin_password = "admin123"; // À changer plus tard

// Vérifier si l'utilisateur est déjà connecté
$is_logged_in = isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;

// Traitement du login
if (isset($_POST['login'])) {
    if ($_POST['password'] === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        $is_logged_in = true;
    } else {
        $error = "Mot de passe incorrect !";
    }
}

// Traitement du logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit();
}

// Traitement des actions admin
if ($is_logged_in) {
    // Calcul des revenus totaux
    $sql_revenus = "SELECT SUM(d.prix * r.nombre_personnes * DATEDIFF(r.date_retour, r.date_depart)) as total FROM reservations r LEFT JOIN destinations d ON r.destination_id = d.id WHERE r.date_retour > r.date_depart";
    $revenus = $pdo->query($sql_revenus)->fetch(PDO::FETCH_ASSOC);
    $revenus_totaux = $revenus['total'] ?? 0;
    
    // Destinations les plus populaires
    $sql_populaires = "SELECT d.pays, d.ville, COUNT(r.id) as nb_reservations FROM destinations d LEFT JOIN reservations r ON d.id = r.destination_id GROUP BY d.id ORDER BY nb_reservations DESC LIMIT 5";
    $destinations_populaires = $pdo->query($sql_populaires)->fetchAll(PDO::FETCH_ASSOC);
    
    // Réservations par mois (pour graphique)
    $sql_mois = "SELECT DATE_FORMAT(date_reservation, '%Y-%m') as mois, COUNT(*) as total FROM reservations GROUP BY mois ORDER BY mois DESC LIMIT 6";
    $reservations_par_mois = $pdo->query($sql_mois)->fetchAll(PDO::FETCH_ASSOC);
    
    // Ajouter une destination
    if (isset($_POST['add_destination'])) {
        $pays = htmlspecialchars($_POST['pays']);
        $ville = htmlspecialchars($_POST['ville']);
        $description = htmlspecialchars($_POST['description']);
        $prix = floatval($_POST['prix']);
        $image_style = htmlspecialchars($_POST['image_style']);
        
        try {
            $sql = "INSERT INTO destinations (pays, ville, description, prix, image_style) VALUES (:pays, :ville, :description, :prix, :image_style)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':pays' => $pays,
                ':ville' => $ville,
                ':description' => $description,
                ':prix' => $prix,
                ':image_style' => $image_style
            ]);
            $success = "Destination ajoutée avec succès !";
        } catch (PDOException $e) {
            $error = "Erreur : " . $e->getMessage();
        }
    }
    
    // Supprimer une destination
    if (isset($_GET['delete'])) {
        $id = intval($_GET['delete']);
        try {
            $sql = "DELETE FROM destinations WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            $success = "Destination supprimée avec succès !";
        } catch (PDOException $e) {
            $error = "Erreur : " . $e->getMessage();
        }
    }
    
    // Modifier une destination
    if (isset($_POST['edit_destination'])) {
        $id = intval($_POST['id']);
        $pays = htmlspecialchars($_POST['pays']);
        $ville = htmlspecialchars($_POST['ville']);
        $description = htmlspecialchars($_POST['description']);
        $prix = floatval($_POST['prix']);
        $image_style = htmlspecialchars($_POST['image_style']);
        
        try {
            $sql = "UPDATE destinations SET pays = :pays, ville = :ville, description = :description, prix = :prix, image_style = :image_style WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':pays' => $pays,
                ':ville' => $ville,
                ':description' => $description,
                ':prix' => $prix,
                ':image_style' => $image_style,
                ':id' => $id
            ]);
            $success = "Destination modifiée avec succès !";
        } catch (PDOException $e) {
            $error = "Erreur : " . $e->getMessage();
        }
    }
    
    // Supprimer une réservation
    if (isset($_GET['delete_reservation'])) {
        $id = intval($_GET['delete_reservation']);
        try {
            $sql = "DELETE FROM reservations WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
            $success = "Réservation supprimée avec succès !";
        } catch (PDOException $e) {
            $error = "Erreur : " . $e->getMessage();
        }
    }
    
    // Exporter les réservations en CSV
    if (isset($_GET['export_csv'])) {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename=reservations_' . date('Y-m-d') . '.csv');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, array('ID', 'Client', 'Email', 'Destination', 'Date Départ', 'Date Retour', 'Personnes', 'Date Réservation'));
        
        $sql = "SELECT r.*, d.pays as dest_pays, d.ville as dest_ville FROM reservations r LEFT JOIN destinations d ON r.destination_id = d.id ORDER BY r.date_reservation DESC";
        $export_data = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
        
        foreach ($export_data as $row) {
            fputcsv($output, array(
                $row['id'],
                $row['nom_client'],
                $row['email_client'],
                $row['dest_pays'] . ' - ' . $row['dest_ville'],
                $row['date_depart'],
                $row['date_retour'],
                $row['nombre_personnes'],
                $row['date_reservation']
            ));
        }
        fclose($output);
        exit();
    }
    
    // Récupérer toutes les destinations
    $destinations = $pdo->query("SELECT * FROM destinations ORDER BY pays, ville")->fetchAll(PDO::FETCH_ASSOC);
    
    // Récupérer toutes les réservations avec JOIN sur destinations
    $sql = "SELECT r.*, d.pays as dest_pays, d.ville as dest_ville, d.prix as dest_prix 
            FROM reservations r 
            LEFT JOIN destinations d ON r.destination_id = d.id 
            ORDER BY r.date_reservation DESC";
    $reservations = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
    
    // Récupérer une destination pour édition
    $edit_destination = null;
    if (isset($_GET['edit'])) {
        $id = intval($_GET['edit']);
        $stmt = $pdo->prepare("SELECT * FROM destinations WHERE id = :id");
        $stmt->execute([':id' => $id]);
        $edit_destination = $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration - VoyageLux</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .admin-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .admin-header {
            background: linear-gradient(135deg, #1a2332 0%, #2c3e50 100%);
            color: white;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .admin-header h1 {
            margin: 0;
        }
        
        .admin-actions {
            display: flex;
            gap: 10px;
        }
        
        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
        }
        
        .export-btn {
            background: #27ae60;
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
        }
        
        .export-btn:hover {
            background: #229954;
        }
        
        .logout-btn:hover {
            background: #c0392b;
        }
        
        .admin-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            transition: transform 0.3s;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #0066cc;
        }
        
        .stat-label {
            color: #666;
            margin-top: 5px;
        }
        
        .admin-section {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .admin-section h2 {
            margin-bottom: 20px;
            color: #1a2332;
            border-bottom: 2px solid #0066cc;
            padding-bottom: 10px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        
        .btn-submit {
            background: #0066cc;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        
        .btn-submit:hover {
            background: #0052a3;
        }
        
        .btn-danger {
            background: #e74c3c;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 12px;
        }
        
        .btn-warning {
            background: #f39c12;
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 12px;
        }
        
        .btn-info {
            background: #17a2b8;
            color: white;
            padding: 5px 12px;
            border: none;
            border-radius: 3px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 12px;
        }
        
        .table-responsive {
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        th {
            background: #f5f5f5;
            font-weight: bold;
        }
        
        tr:hover {
            background: #f9f9f9;
        }
        
        .alert-success {
            background: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .alert-error {
            background: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .login-container {
            max-width: 400px;
            margin: 100px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        
        .login-container h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 11px;
            font-weight: bold;
        }
        
        .badge-success {
            background: #d4edda;
            color: #155724;
        }
        
        .popular-list {
            list-style: none;
            padding: 0;
        }
        
        .popular-list li {
            padding: 10px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
        }
        
        .chart-container {
            max-width: 400px;
            margin: 0 auto;
        }
        
        @media (max-width: 768px) {
            .admin-stats {
                grid-template-columns: 1fr;
            }
            
            th, td {
                font-size: 12px;
                padding: 8px;
            }
            
            .admin-header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
        }
    </style>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    
    <div class="admin-container">
        <?php if (!$is_logged_in): ?>
            <!-- Formulaire de login -->
            <div class="login-container">
                <h2>🔐 Administration VoyageLux</h2>
                <?php if (isset($error)): ?>
                    <div class="alert-error"><?php echo $error; ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Mot de passe</label>
                        <input type="password" name="password" required>
                    </div>
                    <button type="submit" name="login" class="btn-submit" style="width:100%">Se connecter</button>
                </form>
            </div>
        <?php else: ?>
            <!-- Interface Admin -->
            <div class="admin-header">
                <h1>✈️ Administration VoyageLux</h1>
                <div class="admin-actions">
                    <a href="?export_csv=1" class="export-btn">📊 Exporter CSV</a>
                    <a href="?logout=1" class="logout-btn">Déconnexion</a>
                </div>
            </div>
            
            <?php if (isset($success)): ?>
                <div class="alert-success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($error)): ?>
                <div class="alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <!-- Statistiques améliorées -->
            <div class="admin-stats">
                <div class="stat-card">
                    <div class="stat-number"><?php echo count($destinations); ?></div>
                    <div class="stat-label">Destinations</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo count($reservations); ?></div>
                    <div class="stat-label">Réservations</div>
                </div>
                <?php 
                $total_voyageurs = 0;
                foreach ($reservations as $r) {
                    $total_voyageurs += intval($r['nombre_personnes'] ?? 1);
                }
                ?>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total_voyageurs; ?></div>
                    <div class="stat-label">Voyageurs</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo number_format($revenus_totaux, 0, ',', ' '); ?> €</div>
                    <div class="stat-label">Chiffre d'affaires</div>
                </div>
            </div>
            
            <!-- Graphique et destinations populaires -->
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 30px;">
                <div class="admin-section">
                    <h2>📈 Réservations par mois</h2>
                    <div class="chart-container">
                        <canvas id="reservationsChart"></canvas>
                    </div>
                </div>
                <div class="admin-section">
                    <h2>🏆 Destinations populaires</h2>
                    <ul class="popular-list">
                        <?php foreach ($destinations_populaires as $pop): ?>
                        <li>
                            <strong><?php echo htmlspecialchars($pop['pays'] . ' - ' . $pop['ville']); ?></strong>
                            <span class="badge badge-success"><?php echo $pop['nb_reservations']; ?> résa(s)</span>
                        </li>
                        <?php endforeach; ?>
                        <?php if (empty($destinations_populaires)): ?>
                        <li>Aucune réservation pour le moment</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
            
            <!-- Formulaire ajout/modification destination -->
            <div class="admin-section">
                <h2><?php echo $edit_destination ? '✏️ Modifier la destination' : '➕ Ajouter une destination'; ?></h2>
                <form method="POST">
                    <?php if ($edit_destination): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_destination['id']; ?>">
                    <?php endif; ?>
                    <div class="form-group">
                        <label>Pays</label>
                        <input type="text" name="pays" required value="<?php echo $edit_destination ? htmlspecialchars($edit_destination['pays']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Ville</label>
                        <input type="text" name="ville" required value="<?php echo $edit_destination ? htmlspecialchars($edit_destination['ville']) : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="3" required><?php echo $edit_destination ? htmlspecialchars($edit_destination['description']) : ''; ?></textarea>
                    </div>
                    <div class="form-group">
                        <label>Prix (€ par jour)</label>
                        <input type="number" name="prix" step="0.01" required value="<?php echo $edit_destination ? $edit_destination['prix'] : ''; ?>">
                    </div>
                    <div class="form-group">
                        <label>Style d'image (CSS background)</label>
                        <input type="text" name="image_style" placeholder="linear-gradient(...), url('image.jpg')" value="<?php echo $edit_destination ? htmlspecialchars($edit_destination['image_style']) : ''; ?>">
                    </div>
                    <button type="submit" name="<?php echo $edit_destination ? 'edit_destination' : 'add_destination'; ?>" class="btn-submit">
                        <?php echo $edit_destination ? 'Modifier' : 'Ajouter'; ?>
                    </button>
                    <?php if ($edit_destination): ?>
                        <a href="admin.php" class="btn-warning" style="margin-left: 10px;">Annuler</a>
                    <?php endif; ?>
                </form>
            </div>
            
            <!-- Liste des destinations -->
            <div class="admin-section">
                <h2>🌍 Toutes les destinations</h2>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Pays</th>
                                <th>Ville</th>
                                <th>Description</th>
                                <th>Prix/jour</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($destinations as $d): ?>
                            <tr>
                                <td><?php echo $d['id']; ?></td>
                                <td><?php echo htmlspecialchars($d['pays']); ?></td>
                                <td><?php echo htmlspecialchars($d['ville']); ?></td>
                                <td><?php echo substr(htmlspecialchars($d['description']), 0, 50) . '...'; ?></td>
                                <td><?php echo number_format($d['prix'], 0, ',', ' '); ?> €</td>
                                <td>
                                    <a href="?edit=<?php echo $d['id']; ?>" class="btn-warning">Modifier</a>
                                    <a href="?delete=<?php echo $d['id']; ?>" class="btn-danger" onclick="return confirm('Supprimer cette destination ?')">Supprimer</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <!-- Liste des réservations -->
            <div class="admin-section">
                <h2>📋 Toutes les réservations</h2>
                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Client</th>
                                <th>Email</th>
                                <th>Destination</th>
                                <th>Pays</th>
                                <th>Départ</th>
                                <th>Retour</th>
                                <th>Durée</th>
                                <th>Personnes</th>
                                <th>Date réservation</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($reservations as $r): 
                                $duree = '-';
                                if ($r['date_depart'] && $r['date_retour']) {
                                    $depart = new DateTime($r['date_depart']);
                                    $retour = new DateTime($r['date_retour']);
                                    if ($retour > $depart) {
                                        $duree = $depart->diff($retour)->days . ' nuit(s)';
                                    }
                                }
                            ?>
                            <tr>
                                <td><?php echo $r['id']; ?></td>
                                <td><?php echo htmlspecialchars($r['nom_client'] ?? '-'); ?></td>
                                <td><?php echo htmlspecialchars($r['email_client'] ?? '-'); ?></td>
                                <td>
                                    <?php if ($r['dest_ville']): ?>
                                        <strong><?php echo htmlspecialchars($r['dest_ville']); ?></strong>
                                        <br><small class="badge badge-success">ID: <?php echo $r['destination_id']; ?></small>
                                    <?php else: ?>
                                        <span class="badge" style="background:#ddd;">ID: <?php echo $r['destination_id']; ?></span>
                                    <?php endif; ?>
                                </td>
                                <td><?php echo htmlspecialchars($r['dest_pays'] ?? '-'); ?></td>
                                <td><?php echo $r['date_depart'] ? date('d/m/Y', strtotime($r['date_depart'])) : '-'; ?></td>
                                <td><?php echo $r['date_retour'] ? date('d/m/Y', strtotime($r['date_retour'])) : '-'; ?></td>
                                <td><?php echo $duree; ?></td>
                                <td><?php echo intval($r['nombre_personnes'] ?? 1); ?></td>
                                <td><?php echo $r['date_reservation'] ? date('d/m/Y H:i', strtotime($r['date_reservation'])) : '-'; ?></td>
                                <td>
                                    <a href="?delete_reservation=<?php echo $r['id']; ?>" class="btn-danger" onclick="return confirm('Supprimer cette réservation ?')">Supprimer</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <script>
                // Graphique des réservations
                const ctx = document.getElementById('reservationsChart').getContext('2d');
                const moisLabels = [<?php 
                    $labels = array_reverse($reservations_par_mois);
                    foreach ($labels as $m) {
                        echo "'" . date('M Y', strtotime($m['mois'] . '-01')) . "',";
                    }
                ?>];
                const moisData = [<?php 
                    foreach (array_reverse($reservations_par_mois) as $m) {
                        echo $m['total'] . ",";
                    }
                ?>];
                
                new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: moisLabels,
                        datasets: [{
                            label: 'Réservations',
                            data: moisData,
                            backgroundColor: 'rgba(0, 102, 204, 0.2)',
                            borderColor: '#0066cc',
                            borderWidth: 2,
                            tension: 0.3,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        plugins: {
                            legend: {
                                position: 'top',
                            }
                        }
                    }
                });
            </script>
        <?php endif; ?>
    </div>
</body>
</html>