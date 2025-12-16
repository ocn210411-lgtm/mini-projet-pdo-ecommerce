<?php
require_once __DIR__ . '/models/Produit.php';
$produit = new Produit();

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];
$p = $produit->find($id);

if (!$p) {
    header("Location: index.php");
    exit;
}

/* ===== UPDATE ===== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nom = $_POST['nom'] ?? '';
    $prix = $_POST['prix'] ?? '';
    $quantite = $_POST['quantite'] ?? '';

    $imageName = null;

    /* ===== NOUVELLE IMAGE ? ===== */
    if (!empty($_FILES['image']['name'])) {

        $uploadDir = __DIR__ . '/../uploads/';
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        $ext = strtolower(pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION));

        if (in_array($ext, $allowed)) {
            $imageName = uniqid('prod_') . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], $uploadDir . $imageName);
        }
    }

    $produit->update($id, $nom, $prix, $quantite, $imageName);

header('Location: dashboard.php');

    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Modifier produit</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<section class="produit">
    <h1>Modifier le produit</h1>

    <form method="POST" enctype="multipart/form-data">

        <label>Nom</label>
        <input type="text" name="nom" value="<?= htmlspecialchars($p['nom']); ?>" required>

        <label>Prix</label>
        <input type="number" name="prix" value="<?= $p['prix']; ?>" required>

        <label>Quantité</label>
        <input type="number" name="quantite" value="<?= $p['quantite']; ?>" required>

        <label>Image actuelle</label><br>
        <?php
        $image = !empty($p['image']) ? $p['image'] : 'default.jpg';
        ?>
        <img src="../uploads/<?= htmlspecialchars($image); ?>" width="120" style="margin-bottom:15px;"><br>

        <label>Nouvelle image (optionnel)</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit" class="enregistrer">Enregistrer</button>

    </form>

    <p><a href="dashboard.php" class="retour">Retour</a></p>
</section>

</body>
</html>
