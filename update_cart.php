<?php
session_start();

$id = $_POST['id'];

if (isset($_POST['plus'])) {
    $_SESSION['cart'][$id]++;
}

if (isset($_POST['minus'])) {
    $_SESSION['cart'][$id]--;
    if ($_SESSION['cart'][$id] <= 0) {
        unset($_SESSION['cart'][$id]);
    }
}

header("Location: cart.php");