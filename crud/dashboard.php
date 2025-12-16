<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}


require_once __DIR__ . '/models/Produit.php';
$prod = new Produit();
$produits = $prod->lesproduits();

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Gestion des produits</title>
    <link rel="stylesheet" href="../style.css">
</head>
<style>
    /* ================= DASHBOARD GLOBAL ================= */
body {
    margin: 0;
    font-family: "Segoe UI", Arial, sans-serif;
    background-color: #f2f2f2;
}

/* ================= HEADER ================= */
.site-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 50px;
    background-color: rgb(201, 201, 201);
    box-shadow: 0 2px 12px rgba(0,0,0,0.15);
    position: sticky;
    top: 0;
    z-index: 100;
}

.logo {
    font-size: 22px;
    font-weight: 600;
    color: brown;
}

.menu a {
    margin-left: 20px;
    text-decoration: none;
    color: brown;
    font-weight: 500;
}

/* Bouton déconnexion */
.menu .btn-delete {
    background-color: brown;
    color: white !important;
    padding: 8px 16px;
    border-radius: 5px;
}

.menu .btn-delete:hover {
    background-color: rgb(118, 28, 28);
}

/* ================= DASHBOARD SECTION ================= */
.dashboard {
    max-width: 1300px;
    margin: 50px auto;
    padding: 40px;
    background-color: white;
    border-radius: 10px;
    box-shadow: 0 0 25px rgba(0,0,0,0.15);
}

.dashboard h1 {
    color: brown;
    margin-bottom: 10px;
}

.dashboard h2 {
    margin-top: 40px;
    color: #333;
}

/* ================= BOUTON AJOUTER ================= */
.btn-add {
    display: inline-block;
    margin-top: 15px;
    background-color: brown;
    color: white;
    text-decoration: none;
    padding: 10px 20px;
    border-radius: 6px;
    font-weight: 500;
    transition: 0.3s;
}

.btn-add:hover {
    background-color: rgb(118, 28, 28);
}

/* ================= PRODUITS ================= */
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
    gap: 25px;
    margin-top: 25px;
}

.product-card {
    background-color: #fafafa;
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
    transition: transform 0.25s, box-shadow 0.25s;
}

.product-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 6px 18px rgba(0,0,0,0.15);
}

.product-img img {
    width: 100%;
    height: 180px;
    object-fit: cover;
    background-color: #eaeaea;
}

/* ================= INFO ================= */
.product-info {
    padding: 15px;
    text-align: center;
}

.product-info h3 {
    color: brown;
    font-size: 16px;
    margin-bottom: 8px;
}

.price {
    font-weight: 600;
    color: #333;
}

.stock {
    font-size: 13px;
    color: gray;
}

/* ================= ACTIONS ================= */
/* ===== FIX DÉFINITIF BOUTONS DASHBOARD ===== */
.product-actions {
    display: flex;
    justify-content: center;
    gap: 12px;
}

.product-actions a {
    display: flex;                 /* IMPORTANT */
    align-items: center;
    justify-content: center;

    width: 90px;                   /* largeur FIXE */
    height: 34px;                  /* hauteur FIXE */

    padding: 0;                    /* on annule */
    margin: 0;

    font-size: 13px;
    font-weight: 500;
    box-sizing: border-box;        /* CRUCIAL */
    text-decoration: none;
    border-radius: 4px;
}

/* Modifier */
.product-actions .btn-edit {
    background-color: #fff;
    color: brown;
    border: 1px solid brown;
}

/* Supprimer */
.product-actions .btn-delete {
    background-color: brown;
    color: #fff;
    border: 1px solid brown;
}

/* Hover */
.product-actions .btn-edit:hover {
    background-color: brown;
    color: white;
}

.product-actions .btn-delete:hover {
    background-color: rgb(118, 28, 28);
}



</style>
<body>

<!-- ================= HEADER ================= -->
<header class="site-header">
    <div class="logo">Admin - Ma Boutique</div>
    <nav class="menu">
        <a href="index.php">Retour à la boutique</a>
        <a href="logout.php" class="btn-delete">Déconnexion</a>
    </nav>
</header>

<!-- ================= DASHBOARD ================= -->
<section class="dashboard">
    <h1>Gestion des produits</h1>
    <a href="ajouter.php" class="btn-add">+ Ajouter un produit</a>

    <h2>Liste des produits</h2>
    <div class="products-grid">
        <?php foreach ($produits as $p): ?>
            <div class="product-card">
                <div class="product-img">
                    <?php
$image = !empty($p['image']) ? $p['image'] : 'default.jpg';
?>
<img src="../uploads/<?= htmlspecialchars($image); ?>" alt="<?= htmlspecialchars($p['nom']); ?>">

                </div>
                <div class="product-info">
                    <h3><?= htmlspecialchars($p['nom']); ?></h3>
                    <p class="price"><?= number_format($p['prix'], 0, ',', ' '); ?> FCFA</p>
                    <p class="stock">Stock : <?= $p['quantite']; ?></p>
                </div>
<div class="product-actions">
    <a href="edit.php?id=<?= $p['id']; ?>" class="btn-edit">Modifier</a>
    <a href="delete.php?id=<?= $p['id']; ?>" onclick="return confirm('Supprimer ce produit ?');" class="btn-delete">Supprimer</a>
</div>

            </div>
        <?php endforeach; ?>
    </div>
</section>

</body>
</html>
