<?php
    session_start();
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<style>
form {
    display: flex;
    flex-direction: column;
    width: 300px;
    margin: 0 auto;
    border: 1px solid brown;
    padding: 20px;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    margin-top: 50px;
}

.h2 {
    text-align: center;
    color: brown;
    margin-top: 20px;

}
label {
    margin-top: 10px;
    margin-bottom: 5px;
    font-weight: bold;
}
input {
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 5px;
}
button {
    margin-top: 20px;
    padding: 10px;
    background-color: brown;
    color: white;
    border: none;
    border-radius: 5px;
    cursor: pointer;
}
button:hover {
    background-color: rgb(118, 28, 28);
    transition: 0.3s;
}
body {
    font-family: Arial, sans-serif;
    background-color: #f4f4f4;
}   



</style>

<body>
    <h2 class="h2">Formulaire d'authentification</h2>
    <form action="auth.php" method="POST">
        <label for="" class="user">Nom d'utilisateur</label>
        <input type="text" name="login" required>
        <label for="" class="pswd">Mot de passe</label>
        <input type="password" name="password" required>
        <button type="submit">Se connecter</button>
    </form>
</body>
</html>