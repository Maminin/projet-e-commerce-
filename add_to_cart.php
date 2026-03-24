<?php
session_start();

// Initialiser panier
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Vérifier si données envoyées
if (isset($_POST['product_id']) && isset($_POST['action'])) {

    $id = $_POST['product_id'];
    $action = $_POST['action'];

    if ($action === "add") {
        // Ajouter produit (1 seule fois)
        $_SESSION['cart'][$id] = 1;
    }

    if ($action === "remove") {
        // Supprimer uniquement ce produit
        unset($_SESSION['cart'][$id]);
    }
}

// Redirection
header("Location: dashboard.php");
exit();