<?php
session_start();
require_once("connexion.php");

$cart = $_SESSION['cart'] ?? [];
$total = 0;
$date = date("d/m/Y");
$invoice_number = rand(1000,9999);
?>

<!DOCTYPE html>
<html>
<head>
<title>Facture</title>

<style>
body {
    font-family: Arial;
    margin: 0;
    background: #f4f4f4;
}

.container {
    width: 800px;
    margin: 30px auto;
    background: white;
    padding: 30px;
    border-radius: 10px;
}

/* HEADER */
.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid #eee;
    padding-bottom: 10px;
}

.logo {
    font-size: 24px;
    font-weight: bold;
    color: #4facfe;
}

.info {
    text-align: right;
    font-size: 14px;
}

/* TITLE */
h2 {
    text-align: center;
    margin: 20px 0;
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
}

th {
    background: #4facfe;
    color: white;
    padding: 10px;
}

td {
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

.total {
    text-align: right;
    font-size: 18px;
    margin-top: 20px;
}

/* BUTTON */
.print-btn {
    margin-top: 20px;
    padding: 12px;
    background: #00c6ff;
    color: white;
    border: none;
    width: 100%;
    cursor: pointer;
    border-radius: 6px;
}

.print-btn:hover {
    background: #0072ff;
}

/* HIDE BUTTON ON PRINT */
@media print {
    .print-btn {
        display: none;
    }
}
</style>

</head>

<body>

<div class="container">

    <!-- HEADER -->
    <div class="header">
        <div class="logo">🛍️ MF SHOP</div>

        <div class="info">
            <strong>Facture N°:</strong> <?php echo $invoice_number; ?><br>
            <strong>Date:</strong> <?php echo $date; ?><br>
            <strong>Client:</strong> <?php echo $_SESSION['user_name']; ?>
        </div>
    </div>

    <h2>FACTURE</h2>

    <!-- TABLE -->
    <table>
        <tr>
            <th>Produit</th>
            <th>Prix</th>
            <th>Quantité</th>
            <th>Total</th>
        </tr>

        <?php foreach ($cart as $id => $qty): ?>
        <?php
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();

        if (!$product) continue;

        $subtotal = $product['price'] * $qty;
        $total += $subtotal;
        ?>

        <tr>
            <td><?php echo $product['name']; ?></td>
            <td><?php echo $product['price']; ?> FCFA</td>
            <td><?php echo $qty; ?></td>
            <td><?php echo $subtotal; ?> FCFA</td>
        </tr>

        <?php endforeach; ?>
    </table>

    <!-- TOTAL -->
    <div class="total">
        <strong>Total à payer : <?php echo $total; ?> FCFA</strong>
    </div>

    <!-- PRINT BUTTON -->
    <button class="print-btn" onclick="window.print()">
        🖨️ Imprimer la facture
    </button>
   
<!-- BOUTON RETOUR À L'ACCUEIL -->
<a href="dashboard.php" class="back-home">Retour à l'accueil</a>

<style>
/* Cacher le lien retour lors de l'impression */
@media print {
    .back-home {
        display: none;
    }
}
.back-home {
    display: inline-block;
    margin: 20px auto;
    padding: 10px 20px;
    background-color: #4facfe;
    color: white;
    text-decoration: none;
    border-radius: 6px;
    transition: background 0.3s, transform 0.2s;
}

.back-home:hover {
    background-color: #0072ff;
    transform: translateY(-2px);
}
</style>
</div>

</body>
</html>