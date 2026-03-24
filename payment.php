<?php
session_start();

// vider panier après paiement
unset($_SESSION['cart']);
?>

<h2>Paiement réussi ✅</h2>
<p>Merci pour votre commande 🎉</p>

<a href="dashboard.php">Retour boutique</a>