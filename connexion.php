<?php
$host = "localhost";
$dbname = "ecommerce_db";
$username = "root";   // par défaut sur WAMP/XAMPP
$password = "";       // vide par défaut

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    
    // Activer les erreurs PDO
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Optionnel : message de succès
    // echo "Connexion réussie !";

} catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
    
}
?>