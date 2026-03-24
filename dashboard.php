<?php
session_start();
require_once("connexion.php");

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Récupérer les produits
$sql = "SELECT * FROM products";
$stmt = $pdo->query($sql);
$products = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Boutique</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
        }

        .header {
            background: rgba(0,0,0,0.7);
            color: white;
            padding: 15px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .header a {
            color: white;
            text-decoration: none;
            margin-left: 10px;
            transition: 0.3s;
        }

        .header a:hover {
            color: #00f2fe;
        }

        .products {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            padding: 30px;
            justify-content: center;
        }

        .card {
            background: white;
            width: 220px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
            text-align: center;
            transition: 0.3s;
            overflow: hidden;
        }

        .card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            transition: transform 0.3s;
        }

        .card:hover img {
            transform: scale(1.1);
        }

        .card h3 {
            margin: 10px 0 5px 0;
        }

        .card p {
            margin: 0 0 10px 0;
        }

        button {
            margin-top: 5px;
            padding: 10px;
            width: 100%;
            border: none;
            border-radius: 8px;
            background: #4facfe;
            color: white;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #00c6ff;
            transform: scale(1.05);
        }

        /* bouton supprimer admin */
        .delete-btn {
            background: red;
            margin-top: 5px;
        }

        .delete-btn:hover {
            background: darkred;
        }

        @keyframes bounce {
            0% { transform: scale(1); }
            50% { transform: scale(1.3); }
            100% { transform: scale(1); }
        }

        .bounce {
            animation: bounce 0.4s;
        }
        .toast {
    position: fixed;
    top: 30px;
    left: 50%;
    transform: translateX(-50%) translateY(-30px);
    background: linear-gradient(135deg, #ff7b00, #ffb347);
    color: white;
    padding: 18px 30px;
    border-radius: 12px;
    font-weight: bold;
    font-size: 16px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.3);
    opacity: 0;
    z-index: 9999;
    transition: all 0.6s ease;
}

/* Visible */
.toast.show {
    opacity: 1;
    transform: translateX(-50%) translateY(0);
}

/* Variante suppression */
.toast.error {
    background: linear-gradient(135deg, #ff416c, #ff4b2b);
}
        /* Responsive */
        @media screen and (max-width: 600px) {
            .products {
                flex-direction: column;
                align-items: center;
            }
            .card {
                width: 90%;
            }
        }
    </style>
</head>
<div id="toast" class="toast"></div>
<body>

<div class="header">
    <div>Bienvenue <?php echo $_SESSION['user_name']; ?> 🛍️</div>
    <div>
        <a href="cart.php" id="cart">
            Panier (<?php echo isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0; ?>)
        </a>

        <!-- MENU ADMIN -->
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            | <a href="admin.php">Admin ⚙️</a>
        <?php endif; ?>

        | <a href="logout.php">Déconnexion</a>
    </div>
</div>

<div class="products">
    <?php foreach ($products as $product): ?>
        <div class="card">
            <!-- IMAGE -->
            <img src="<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>">

            <h3><?php echo $product['name']; ?></h3>
            <p><?php echo $product['price']; ?> FCFA</p>

            <!-- Ajouter au panier -->
            <?php 
$isInCart = isset($_SESSION['cart'][$product['id']]);
?>

<form method="POST" action="add_to_cart.php" class="cartForm">
    <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

    <?php if ($isInCart): ?>
        <button type="submit" name="action" value="remove" style="background:red;">
            Retirer du panier ❌
        </button>
    <?php else: ?>
        <button type="submit" name="action" value="add">
            Ajouter au panier 🛒
        </button>
    <?php endif; ?>
</form>

            <!-- SUPPRESSION (ADMIN SEULEMENT) -->
            <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                <form method="POST" action="delete_product.php">
                    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
                    <button type="submit" class="delete-btn">Supprimer ❌</button>
                </form>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<script>
function showToast(message, type = "success") {
    let toast = document.getElementById("toast");

    toast.innerText = message;
    toast.className = "toast show";

    if (type === "error") {
        toast.classList.add("error");
    }

    setTimeout(() => {
        toast.classList.remove("show");
    }, 7000); // ✅7 secondes
}
     
document.querySelectorAll(".cartForm").forEach(form => {
    form.addEventListener("submit", function() {
        let cart = document.getElementById("cart");

        // animation panier
        cart.classList.add("bounce");
        setTimeout(() => cart.classList.remove("bounce"), 400);

        let btn = this.querySelector("button");

        if (btn.textContent.includes("Retirer")) {
            showToast("Produit retiré du panier ❌", "error");
        } else {
            showToast("Produit ajouté au panier 🛒", "success");
        }
    });
});
</script>

</body>
</html>