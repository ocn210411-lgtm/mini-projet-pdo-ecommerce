<?php
require_once __DIR__ . '/models/Produit.php';
$produit = new Produit();

if (isset($_GET['id'])) {
    $produit->delete($_GET['id']);
}

header("Location: index.php");
exit;
?>