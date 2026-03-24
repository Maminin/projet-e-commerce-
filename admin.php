<?php
session_start();
require_once("connexion.php");

// Vérifier si admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// ✅ Ajouter produit AVEC IMAGE
if (isset($_POST['add'])) {

    $name = $_POST['name'];
    $price = $_POST['price'];

    // Gestion image
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {

        $image_name = $_FILES['image']['name'];
        $tmp_name = $_FILES['image']['tmp_name'];

        $new_name = time() . "_" . $image_name;
        $folder = "images/" . $new_name;

        move_uploaded_file($tmp_name, $folder);

    } else {
        $folder = null;
    }

    // Insertion avec image
    $stmt = $pdo->prepare("INSERT INTO products (name, price, image) VALUES (?, ?, ?)");
    $stmt->execute([$name, $price, $folder]);
}

// Supprimer produit
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];

    // 🔥 (optionnel) supprimer aussi l'image du serveur
    $stmt = $pdo->prepare("SELECT image FROM products WHERE id=?");
    $stmt->execute([$id]);
    $product = $stmt->fetch();

    if ($product && $product['image'] && file_exists($product['image'])) {
        unlink($product['image']);
    }

    $pdo->prepare("DELETE FROM products WHERE id=?")->execute([$id]);
}

// Récupérer produits
$products = $pdo->query("SELECT * FROM products")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin</title>

<style>
body {
    font-family: Arial;
    background: linear-gradient(135deg, #4facfe, #00f2fe);
    padding: 20px;
}

.container {
    background: white;
    padding: 20px;
    border-radius: 10px;
}

input, button {
    padding: 10px;
    margin: 5px;
}

button {
    background: #4facfe;
    color: white;
    border: none;
    cursor: pointer;
}

button:hover {
    background: #00c6ff;
}

.delete {
    background: red;
}

.delete:hover {
    background: darkred;
}

.product {
    display: flex;
    align-items: center;
    gap: 15px;
    margin-bottom: 15px;
    padding: 10px;
    border-bottom: 1px solid #ddd;
}

.product img {
    width: 60px;
    height: 60px;
    object-fit: cover;
    border-radius: 8px;
}
</style>
</head>

<body>

<div class="container">

<h2>Admin - Gestion des produits ⚙️</h2>

<!-- AJOUT PRODUIT -->
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" placeholder="Nom produit" required>
    <input type="number" name="price" placeholder="Prix" required>
    <input type="file" name="image" required>
    <button name="add">Ajouter</button>
</form>

<hr>

<h3>Liste des produits</h3>

<?php foreach ($products as $p): ?>
    <div class="product">

        <!-- IMAGE -->
        <img src="<?php echo $p['image']; ?>">

        <!-- INFOS -->
        <div>
            <strong><?php echo $p['name']; ?></strong><br>
            <?php echo $p['price']; ?> FCFA
        </div>

        <!-- DELETE -->
        <a href="?delete=<?php echo $p['id']; ?>">
            <button class="delete">Supprimer</button>
        </a>

    </div>
<?php endforeach; ?>

</div>

</body>
</html>