<?php
require 'config.php';

// --- Suppression d'un produit ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin_product.php"); // redirect pou refresh lis
    exit;
}

//  Recuperer tous les produits
$products = getAllProducts($pdo);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Administration Produits</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<h1>Gestion des produits</h1>

<a class="btn" href="product_form.php">Ajouter un produit</a>

<table>
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Prix</th>
        <th>Stock</th>
        <th>Categorie</th>
        <th>Actions</th>
    </tr>
    <?php foreach ($products as $p): ?>
    <tr>
        <td><?= $p['id'] ?></td>
        <td><?= htmlspecialchars($p['name']) ?></td>
        <td><?= number_format($p['price'], 2) ?></td>
        <td><?= $p['quantity_in_stock'] ?></td>
        <td><?= htmlspecialchars($p['category']) ?></td>
        <td>
            <a class="btn" href="product_form.php?id=<?= $p['id'] ?>"> Modifier</a>
            <a class="btn" href="admin_product.php?delete=<?= $p['id'] ?>" onclick="return confirm('Supprimer ce produit ?');">Supprimer</a>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>
