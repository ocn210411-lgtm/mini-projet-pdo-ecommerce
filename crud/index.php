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
    <title>Boutique</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
</head>
<style>
    /* ================= HEADER ================= */
.site-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 60px;
    background-color: rgb(201, 201, 201);
    box-shadow: 0 2px 10px rgba(0,0,0,0.15);
}

.logo {
    font-size: 24px;
    font-weight: bold;
    color: brown;
}

.menu a {
    margin-left: 20px;
    text-decoration: none;
    color: brown;
    font-weight: 500;
}

/* ================= HERO ================= */
.hero {
    position: relative;
    height: 70vh;
    background: url("../uploads/Group.png") center/cover no-repeat;
    display: flex;
    align-items: center;
    justify-content: center;
}

.hero-overlay {
    background: rgba(0, 0, 0, 0.45);
    padding: 60px 80px;
    text-align: center;
    border-radius: 8px;
}

.hero-overlay h1 {
    font-size: 42px;
    color: #fff;
}

.hero-overlay p {
    font-size: 18px;
    color: #eee;
    margin-top: 10px;
}


/* ================= SHOP ================= */
.shop {
    padding: 60px;
}

.section-title {
    text-align: center;
    color: brown;
    margin-bottom: 40px;
}

/* ================= PRODUITS ================= */
.products-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    gap: 30px;
}

.product-card {
    background-color: white;
    box-shadow: 0 0 20px rgba(0,0,0,0.18);
    border-radius: 6px;
    overflow: hidden;
    transition: transform 0.3s;
}

.product-card:hover {
    transform: translateY(-5px);
}

.product-img img {
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.product-info {
    padding: 20px;
    text-align: center;
}

.product-info h3 {
    color: brown;
}

.price {
    font-weight: bold;
    margin: 10px 0;
}

.stock {
    font-size: 14px;
    color: gray;
}

.product-actions {
    display: flex;
    justify-content: center;
    gap: 15px;
}

.btn-edit {
    text-decoration: none;
    background-color: rgb(201, 201, 201);
    color: brown;
    padding: 10px 18px;
    border-radius: 5px;
    font-weight: 500;
    border: 1px solid brown;
    transition: 0.3s;
}

.btn-edit:hover {
    background-color: brown;
    color: white;
}

.btn-delete {
    text-decoration: none;
    background-color: brown;
    color: white;
    padding: 10px 18px;
    border-radius: 5px;
    font-weight: 500;
    transition: 0.3s;
}

.btn-delete:hover {
    background-color: rgb(118, 28, 28);
}


/* ================= CONTACT ================= */
.contact {
    padding: 60px;
    background-color: rgb(252, 252, 252);
    text-align: center;
}

.contact form {
    max-width: 400px;
    margin: auto;
    display: flex;
    flex-direction: column;
}

.contact input,
.contact textarea {
    padding: 12px;
    margin-bottom: 15px;
    border: 1px solid gray;
    border-radius: 4px;
}

/* ================= FOOTER ================= */
.footer {
    background-color: rgb(201, 201, 201);
    text-align: center;
    padding: 20px;
    margin-top: 40px;
}


/* ================= GLOBAL ================= */
body {
    margin: 0;
    font-family: 'Segoe UI', Arial, sans-serif;
    background-color: #f4f4f4;
}

.container {
    width: 100%;
    overflow-x: hidden;
}

/* ================= HEADER ================= */
.site-header {
    position: sticky;
    top: 0;
    z-index: 100;
}

.menu a {
    padding: 8px 12px;
    border-radius: 4px;
}

.menu a:hover {
    background-color: rgba(165, 42, 42, 0.1);
}

/* ================= HERO ================= */
.hero {
    margin-bottom: 60px;
}

.hero-overlay {
    max-width: 800px;
}

.hero-overlay h1 {
    font-weight: 600;
    letter-spacing: 1px;
}

.hero-overlay p {
    opacity: 0.9;
}

/* ================= SHOP ================= */
.shop {
    max-width: 1200px;
    margin: auto;
}

.section-title {
    font-size: 32px;
    font-weight: 600;
}

/* ================= PRODUITS ================= */
.product-card {
    display: flex;
    flex-direction: column;
}

.product-img {
    background-color: #eee;
}

.product-info h3 {
    font-size: 18px;
    margin-bottom: 8px;
}

.price {
    color: brown;
    font-size: 17px;
}

.stock {
    margin-top: 5px;
}

.product-actions {
    margin-top: auto;
    padding: 15px;
}

/* ================= BOUTONS ================= */
.btn-edit,
.btn-delete {
    min-width: 110px;
    text-align: center;
}

.btn-edit:active,
.btn-delete:active {
    transform: scale(0.96);
}

/* ================= CONTACT ================= */
.contact {
    margin-top: 80px;
}

.contact h2 {
    color: brown;
}

.contact form {
    background-color: white;
    padding: 30px;
    box-shadow: 0 0 15px rgba(0,0,0,0.15);
    border-radius: 6px;
}

.contact textarea {
    resize: none;
}

/* ================= FOOTER ================= */
.footer {
    font-size: 14px;
    color: #333;
}
.menu .btn-delete {
    background-color: brown;
    color: white !important;
    padding: 10px 18px;
    border-radius: 5px;
    font-weight: 500;
}

.menu .btn-delete:hover {
    background-color: rgb(118, 28, 28);
}
.menu .btn-delete {
    margin-left: 30px;
}

/* ================= BOUTONS CARTES PRODUITS ================= */
.product-actions .btn-edit,
.product-actions .btn-delete {
    padding: 6px 12px;      /* plus petit */
    font-size: 14px;        /* texte plus discret */
    border-radius: 4px;
    min-width: auto;        /* enlève l'effet “gros bouton” */
}

.product-actions {
    padding-top: 10px;
}

.product-actions .btn-edit {
    background-color: transparent;
    color: brown;
    border: 1px solid brown;
}

.product-actions .btn-edit:hover {
    background-color: brown;
    color: white;
}

/* ================= HEADER PRODUITS ================= */
.shop-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 40px;
}

/* ================= BOUTON AJOUTER ================= */
.btn-add {
    text-decoration: none;
    background-color: brown;
    color: white;
    padding: 10px 18px;
    border-radius: 5px;
    font-weight: 500;
    transition: 0.3s;
}

.btn-add:hover {
    background-color: rgb(118, 28, 28);
}

/* ===== FIX BOUTON CONNEXION MENU ===== */
.menu .btn-add {
    background-color: brown;
    color: white !important;
    padding: 10px 18px;
    border-radius: 5px;
    font-weight: 500;
}

.menu .btn-add:hover {
    background-color: rgb(118, 28, 28);
}




</style>
<body>

<!-- ================= HEADER ================= -->
<header class="site-header">
    <div class="logo">Ma Boutique</div>
<nav class="menu">
    <a href="index.php">Accueil</a>
    <a href="#produits">Produits</a>
    <a href="#contact">Contact</a>
    <a href="login.php" class="btn-add">Connexion</a>
</nav>

</header>

<!-- ================= HERO ================= -->
<section class="hero">
    <div class="hero-overlay">
        <h1>Découvrez nos produits</h1>
        <p>Qualité • Prix accessibles • Satisfaction garantie</p>
    </div>
</section>

<!-- ================= PRODUITS ================= -->
<section id="produits" class="shop">
    <h2 class="section-title">Nos Produits</h2>

    <div class="products-grid">
        <?php foreach ($produits as $p): ?>
            <div class="product-card">
                <div class="product-img">
                    <img src="../uploads/<?= htmlspecialchars($p['image']); ?>" alt="<?= htmlspecialchars($p['nom']); ?>">
                </div>
                <div class="product-info">
                    <h3><?= htmlspecialchars($p['nom']); ?></h3>
                    <p class="price"><?= number_format($p['prix'], 0, ',', ' '); ?> FCFA</p>
                    <p class="stock">Stock : <?= $p['quantite']; ?></p>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- ================= CONTACT ================= -->
<section id="contact" class="contact">
    <h2>Contact</h2>
    <p>Une question ? Écrivez-nous.</p>

    <form>
        <input type="text" placeholder="Votre nom">
        <input type="email" placeholder="Votre email">
        <textarea placeholder="Votre message"></textarea>
        <button class="enregistrer">Envoyer</button>
    </form>
</section>

<!-- ================= FOOTER ================= -->
<footer class="footer">
    <p>&copy; <?= date('Y'); ?> Ma Boutique — Tous droits réservés</p>
</footer>

</body>
</html>
