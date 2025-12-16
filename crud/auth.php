<?php
require 'config/Database.php';

session_start();

$db = new Database();
$pdo = $db->getConnection();

$login = $_POST['login'] ?? '';
$password = $_POST['password'] ?? '';

$sql = "SELECT * FROM users WHERE login = :login LIMIT 1";
$stmt = $pdo->prepare($sql);
$stmt->execute([':login' => $login]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user) {
    if ($user['password'] === $password) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['login'] = $user['login'];

        // 🔴 REDIRECTION CORRECTE
        header('Location: dashboard.php');
        exit;
    } else {
        echo "Mot de passe incorrect.";
    }
} else {
    echo "Utilisateur introuvable.";
}
