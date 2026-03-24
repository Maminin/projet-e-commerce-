<?php
session_start();
require_once("config/connexion.php");

$message = "";

// Message si redirection après inscription
if (isset($_GET['registered'])) {
    $message = "Inscription réussie ! Vous pouvez maintenant vous connecter ✅";
}

// Gestion de la connexion
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['role'] = $user['role']; // ✅ AJOUT
            header("Location: dashboard.php");
            exit();
        } else {
            $message = "Mot de passe incorrect ❌";
        }
    } else {
        $message = "Utilisateur non trouvé ❌";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - E-commerce</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 15px;
            width: 350px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            text-align: center;
            animation: fadeIn 0.8s ease-in-out;
        }

        h2 {
            margin-bottom: 20px;
            color: #333;
        }

        input {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            transition: 0.3s;
        }

        input:focus {
            border-color: #4facfe;
            box-shadow: 0 0 5px rgba(79,172,254,0.5);
            outline: none;
        }

        button {
            width: 100%;
            padding: 10px;
            background: #4facfe;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background: #00c6ff;
            transform: scale(1.05);
        }

        p {
            margin-top: 15px;
        }

        a {
            color: #4facfe;
            text-decoration: none;
            font-weight: bold;
        }

        a:hover {
            text-decoration: underline;
        }

        .message {
            margin-bottom: 10px;
            padding: 10px;
            border-radius: 8px;
            animation: slideDown 0.5s ease;
        }

        .error {
            background: #ffe0e0;
            color: #d8000c;
        }

        .success {
            background: #e0ffe5;
            color: #2e7d32;
        }

        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(-20px);}
            to {opacity: 1; transform: translateY(0);}
        }

        @keyframes slideDown {
            from {opacity: 0; transform: translateY(-10px);}
            to {opacity: 1; transform: translateY(0);}
        }
    </style>
</head>

<body>

<div class="container">

<h2>Connexion 🛍️</h2>

<?php 
if ($message != "") { 
    $class = isset($_GET['registered']) ? "success" : "error";
    echo "<p class='message $class'>$message</p>"; 
} 
?>

<form method="POST" id="loginForm">
    <input type="email" name="email" placeholder="Email" required>

    <input type="password" name="password" placeholder="Mot de passe" required>

    <button type="submit" name="login">Se connecter</button>
</form>

<p>Pas encore inscrit ? <a href="register.php">Créer un compte</a></p>

</div>

<script>
// Animation bouton + validation simple
document.getElementById("loginForm").addEventListener("submit", function(e) {
    let email = document.querySelector("input[name='email']").value;
    let password = document.querySelector("input[name='password']").value;

    if(email === "" || password === "") {
        e.preventDefault();
        alert("Veuillez remplir tous les champs ⚠️");
    }
});
</script>

</body>
</html>