<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = htmlspecialchars($_POST['nom']);
    $message = htmlspecialchars($_POST['message']);
    
    // Ici, normalement on envoie un mail, mais pour le test on affiche juste :
    echo "Merci $nom, nous avons bien reçu votre message : <br><em>$message</em>";
    echo "<br><a href='index.php'>Retour au site</a>";
}
?>