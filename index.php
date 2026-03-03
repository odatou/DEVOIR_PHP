<?php
require 'config.php';

// Fetch tout pwodwi
$products = getAllProducts($pdo);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Boutique en ligne</title>
    <link rel="stylesheet" href="style.css">
</head>


<body>
    


<h1>Liste des produits</h1>

<div class="products">

<?php if (empty($products)): ?>
    <p>Aucun produit disponible.</p>
<?php else: ?>
    <?php foreach ($products as $product): ?>
        <div class="product">
            <h3><?= htmlspecialchars($product['name']) ?></h3>

            <p><?= htmlspecialchars($product['description']) ?></p>

            <p class="price">
                <?= number_format($product['price'], 2) ?> $
            </p>

            <p>
                Stock: <?= $product['quantity_in_stock'] ?>
            </p>

            <a class="btn" href="product_detail.php?id=<?= $product['id'] ?>">
                Voir details
            </a>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

</div>

</body>
</html>
