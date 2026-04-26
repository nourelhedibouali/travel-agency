<?php
$host = 'localhost';
$dbname = 'travel-agency';
$user = 'root'; // Par défaut sur XAMPP/WAMP
$pass = '';     // Par défaut vide sur XAMPP/WAMP

try {
    // Connexion via PDO (plus sécurisé)
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    // Configuration pour afficher les erreurs SQL si elles surviennent
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>