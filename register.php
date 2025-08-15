<?php
<?php
require 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name     = trim($_POST['name']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = $_POST['password'];

    if (!$name || !$email || !$phone || !$password) {
        die('Tous les champs sont obligatoires.');
    }

    // Vérifier si l'email ou le téléphone existe déjà
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? OR phone = ?");
    $stmt->execute([$email, $phone]);
    if ($stmt->fetch()) {
        die('Email ou téléphone déjà utilisé.');
    }

    // Hashage du mot de passe
    $hash = password_hash($password, PASSWORD_BCRYPT);

    // Insérer l'utilisateur
    $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
    $stmt->execute([$name, $email, $phone, $hash]);

    header('Location: login.html?success=1');
    exit;
}
?>