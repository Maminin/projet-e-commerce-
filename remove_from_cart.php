<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Vérifier que l'ID du produit est fourni
if (isset($_POST['product_id'])) {
    $product_id = $_POST['product_id'];

    // Supprimer le produit du panier
    if (isset($_SESSION['cart'][$product_id])) {
        unset($_SESSION['cart'][$product_id]);
    }
}

// Retourner sur la page du panier
header("Location: cart.php");
exit();
?>