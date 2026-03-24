<?php
session_start();
require_once("connexion.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Panier</title>

<style>
body {
    font-family: Arial;
    margin: 0;
    background: linear-gradient(135deg, #667eea, #764ba2);
}

.container {
    padding: 20px;
}

.card {
    background: white;
    padding: 20px;
    margin-bottom: 15px;
    border-radius: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    transition: 0.3s;
}

.card:hover {
    transform: scale(1.02);
}

.qty {
    display: flex;
    align-items: center;
}

.qty button {
    width: 30px;
    height: 30px;
    border: none;
    background: #764ba2;
    color: white;
    cursor: pointer;
}

.qty span {
    margin: 0 10px;
}

.delete {
    background: red;
    color: white;
    border: none;
    padding: 8px;
    cursor: pointer;
}

.checkout {
    background: #00c6ff;
    color: white;
    padding: 15px;
    width: 100%;
    border: none;
    margin-top: 20px;
    cursor: pointer;
}

.toast {
    position: fixed;
    top: 20px;
    right: 20px;
    background: green;
    color: white;
    padding: 10px;
    display: none;
}
</style>
</head>

<body>

<div class="container">

<div class="toast" id="toast">Produit ajouté ✅</div>

<?php foreach ($cart as $id => $qty): ?>
<?php
$stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
$stmt->execute([$id]);
$product = $stmt->fetch();
if (!$product) continue;

$subtotal = $product['price'] * $qty;
$total += $subtotal;
?>

<div class="card">
    <div>
        <h3><?php echo $product['name']; ?></h3>
        <p><?php echo $product['price']; ?> FCFA</p>
    </div>

    <!-- QUANTITÉ -->
    <div class="qty">
        <form method="POST" action="update_cart.php">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <button name="minus">-</button>
        </form>

        <span><?php echo $qty; ?></span>

        <form method="POST" action="update_cart.php">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <button name="plus">+</button>
        </form>
    </div>

    <!-- DELETE -->
    <form method="POST" action="remove_from_cart.php">
    <input type="hidden" name="product_id" value="<?php echo $id; ?>">
    <button type="submit" name="delete" class="btn delete">Supprimer</button>
</form>
</div>

<?php endforeach; ?>

<h2>Total : <?php echo $total; ?> FCFA</h2>

<form action="checkout.php">
    <button class="checkout">Passer au paiement 💳</button>
</form>

</div>

<script>
// Notification
function showToast() {
    let toast = document.getElementById("toast");
    toast.style.display = "block";
    setTimeout(() => toast.style.display = "none", 2000);
}
</script>
<a href="dashboard.php" class="btn-back">← Retour à l'accueil</a>

<style>
.btn-back {
    display: inline-block;
    padding: 12px 24px;
    background-color: #007BFF; /* Bleu moderne */
    color: white;
    text-decoration: none;
    font-weight: 600;
    border-radius: 8px;
    transition: background-color 0.3s, transform 0.2s;
}

.btn-back:hover {
    background-color: #0056b3; /* Bleu plus foncé au hover */
    transform: translateY(-2px);
}
</style>
</body>
</html>