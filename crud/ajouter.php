<?php
session_start();
require_once __DIR__ . '/models/Produit.php';

$prod = new Produit();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = $_POST['nom'] ?? '';
    $prix = $_POST['prix'] ?? '';
    $quantite = $_POST['quantite'] ?? '';

    /* ===== UPLOAD IMAGE ===== */
    $imageName = null;

    if (!empty($_FILES['image']['name'])) {

        $uploadDir = __DIR__ . '/../uploads/';
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];

        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {

            $imageName = uniqid('prod_') . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);

        }
    }

    /* ===== INSERT ===== */
    $prod->create($nom, $prix, $quantite, $imageName);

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
    <link rel="stylesheet" href="../style.css">
</head>

<body>
    <section class="produit">
    <h1>Ajouter un produit</h1>
<form action="" method="post" enctype="multipart/form-data">

    <label>Nom du produit</label>
    <input type="text" name="nom" required>

    <label>Prix du produit</label>
    <input type="number" name="prix" required>

    <label>Quantité</label>
    <input type="number" name="quantite" required>

    <label>Image du produit</label>
    <input type="file" name="image" accept="image/*">

    <button type="submit" class="enregistrer">Enregistrer</button>

</form>

    <p><a href="dashboard.php" class="retour">Retour à la liste</a></p>
    </section>

</body>
</html>

