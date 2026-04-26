<?php
require_once 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupération des champs selon votre structure
    $nom_client = htmlspecialchars($_POST['nom_client']);
    $email_client = htmlspecialchars($_POST['email_client']);
    $destination_id = intval($_POST['destination_id']);
    $date_depart = $_POST['date_depart'];
    $date_retour = $_POST['date_retour'];
    
    // Validation des dates
    $errors = [];
    $aujourdhui = date('Y-m-d');
    
    if ($date_depart < $aujourdhui) {
        $errors[] = "La date de départ ne peut pas être dans le passé";
    }
    
    if ($date_retour <= $date_depart) {
        $errors[] = "La date de retour doit être après la date de départ";
    }
    
    if (!empty($errors)) {
        echo "<script>alert('" . implode("\\n", $errors) . "'); window.history.back();</script>";
        exit();
    }
    
    try {
        // Récupérer le pays de la destination pour remplir client_pays
        $stmt = $pdo->prepare("SELECT pays FROM destinations WHERE id = :id");
        $stmt->execute([':id' => $destination_id]);
        $destination = $stmt->fetch(PDO::FETCH_ASSOC);
        $client_pays = $destination ? $destination['pays'] : null;
        
        // Insertion dans la table reservations (avec votre structure)
        $sql = "INSERT INTO reservations (nom_client, email_client, client_pays, destination_id, date_depart, date_retour, date_reservation) 
                VALUES (:nom_client, :email_client, :client_pays, :destination_id, :date_depart, :date_retour, NOW())";
        $stmt = $pdo->prepare($sql);
        
        $stmt->execute([
            ':nom_client' => $nom_client,
            ':email_client' => $email_client,
            ':client_pays' => $client_pays,
            ':destination_id' => $destination_id,
            ':date_depart' => $date_depart,
            ':date_retour' => $date_retour
        ]);
        
        echo "<script>alert('Réservation réussie !'); window.location.href='index.php';</script>";
    } catch (PDOException $e) {
        die("Erreur technique : " . $e->getMessage());
    }
}
?>