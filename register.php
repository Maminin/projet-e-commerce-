<?php
session_start();
require_once("config/connexion.php");

$message = "";
$success = false;

if (isset($_POST['register'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    if (empty($name) || empty($email) || empty($password)) {
        $message = "Tous les champs sont obligatoires ❌";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Email invalide ❌";
    } elseif ($password !== $confirm_password) {
        $message = "Les mots de passe ne correspondent pas ❌";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $message = "Cet email est déjà utilisé ❌";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $hashed_password]);
            $success = true;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Inscription - MF Shop</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&family=Playfair+Display:wght@600;800&display=swap" rel="stylesheet">
<style>
:root {
    --bg-primary: #FDF6EC;
    --accent: #D4742C;
    --accent-hover: #B8601F;
    --text-primary: #1A1208;
    --text-secondary: #6B5D4F;
    --danger: #C0392B;
    --success: #1E8449;
    --border: #E8DDD0;
    --radius: 12px;
}

body {
    margin: 0;
    font-family: 'DM Sans', sans-serif;
    background: linear-gradient(135deg, #667eea, #764ba2);
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 100vh;
}

.container {
    background: var(--bg-primary);
    padding: 40px 30px;
    border-radius: var(--radius);
    width: 100%;
    max-width: 400px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
    animation: fadeSlideUp 0.6s ease-out;
}

h2 {
    text-align: center;
    font-family: 'Playfair Display', serif;
    color: var(--text-primary);
    margin-bottom: 24px;
}

form label {
    display: block;
    margin-bottom: 6px;
    color: var(--text-secondary);
    font-weight: 500;
}

form input {
    width: 100%;
    padding: 12px;
    margin-bottom: 16px;
    border: 2px solid var(--border);
    border-radius: var(--radius);
    font-size: 1rem;
    transition: all 0.3s;
}

form input:focus {
    border-color: var(--accent);
    outline: none;
    box-shadow: 0 0 6px var(--accent);
}

button {
    width: 100%;
    padding: 14px;
    background: var(--accent);
    color: white;
    font-weight: 700;
    border: none;
    border-radius: var(--radius);
    cursor: pointer;
    font-size: 1rem;
    transition: all 0.3s;
}

button:hover {
    background: var(--accent-hover);
    transform: translateY(-2px);
}

.message {
    padding: 12px;
    margin-bottom: 16px;
    border-radius: var(--radius);
    font-weight: 500;
    text-align: center;
}

.error {
    background: #FDEDEC;
    color: var(--danger);
    border: 1px solid #F5B7B1;
}

.success {
    background: #D5F5E3;
    color: var(--success);
    border: 1px solid #82E0AA;
}

.back-link {
    display: block;
    text-align: center;
    margin-top: 18px;
    color: var(--accent);
    text-decoration: none;
    font-weight: 500;
    transition: color 0.3s;
}

.back-link:hover {
    color: var(--accent-hover);
    text-decoration: underline;
}

@keyframes fadeSlideUp {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

@media (max-width: 480px) {
    .container {
        padding: 30px 20px;
    }
}
</style>
</head>
<body>

<div class="container">
    <h2>Créer un compte</h2>

    <?php if($message != ""): ?>
        <div class="message error"><?php echo $message; ?></div>
    <?php elseif($success): ?>
        <div class="message success">Inscription réussie ✅ Redirection...</div>
        <script>
            setTimeout(() => { window.location.href = 'login.php?registered=1'; }, 2000);
        </script>
    <?php endif; ?>

    <form method="POST" id="registerForm">
        <label>Nom :</label>
        <input type="text" name="name" placeholder="Votre nom" required>

        <label>Email :</label>
        <input type="email" name="email" placeholder="exemple@email.com" required>

        <label>Mot de passe :</label>
        <input type="password" name="password" placeholder="Mot de passe" required>

        <label>Confirmer le mot de passe :</label>
        <input type="password" name="confirm_password" placeholder="Confirmer le mot de passe" required>

        <button type="submit" name="register">S’inscrire</button>
    </form>

    <a href="login.php" class="back-link">← Retour à la connexion</a>
</div>

<script>
// Animation au focus sur les inputs
const inputs = document.querySelectorAll("input");
inputs.forEach(input => {
    input.addEventListener("input", () => {
        if(input.value.length > 0){
            input.style.borderColor = '#D4742C';
        } else {
            input.style.borderColor = '#E8DDD0';
        }
    });
});
</script>

</body>
</html>