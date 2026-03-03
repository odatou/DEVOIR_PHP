<?php
require 'config.php';
session_start(); // Pou ajoute nan panier

// Recuperer l'id du produit depuis URL
$id = $_GET['id'] ?? null;

if (!$id) {
    die("Produit non specifie !");
}

// Recuperer produit depuis DB
$product = getProductById($pdo, $id);

if (!$product) {
    die("Produit introuvable !");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($product['name']) ?></title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1><?= htmlspecialchars($product['name']) ?></h1>

<p><?= htmlspecialchars($product['description']) ?></p>
<p>Prix : <?= number_format($product['price'], 2) ?> $</p>
<p>Stock : <?= $product['quantity_in_stock'] ?></p>
<p>Categorie : <?= htmlspecialchars($product['category']) ?></p>

<!-- Formulaire Ajouter au panier -->
<form action="add_to_cart.php" method="post">
    <input type="hidden" name="id" value="<?= $product['id'] ?>">
    <label>Quantite :  <input type="number" name="quantity" value="1" min="1" max="<?= $product['quantity_in_stock'] ?>">
    </label>
    <button type="submit">Ajouter au panier</button>
</form>

<a href="index.php" class="btn"> Retour a la boutique</a>

</body>
</html>
