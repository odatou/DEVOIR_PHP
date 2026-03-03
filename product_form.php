<?php
require 'config.php';

$id = $_GET['id'] ?? null; // Si modifye
$product = null;

if ($id) {
    $product = getProductById($pdo, $id);
}

// Traitement formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $quantity_in_stock = $_POST['quantity_in_stock'];
    $category = $_POST['category'];

    if (isset($_POST['id']) && !empty($_POST['id'])) {
        // UPDATE
        $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, quantity_in_stock=?, category=? WHERE id=?");
        $stmt->execute([$name, $description, $price, $quantity_in_stock, $category, $_POST['id']]);
    } else {
        // CREATE
        $stmt = $pdo->prepare("INSERT INTO products (name, description, price, quantity_in_stock, category) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $description, $price, $quantity_in_stock, $category]);
    }

    header("Location: admin_product.php"); // Retour a la liste apres submit
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title><?= $product ? "Modifier" : "Ajouter" ?> un produit</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1><?= $product ? "Modifier" : "Ajouter" ?> un produit</h1>

<form method="post">
    <?php if ($product): ?>
        <input type="hidden" name="id" value="<?= $product['id'] ?>">
    <?php endif; ?>

    <label>Nom :
        <input type="text" name="name" value="<?= $product['name'] ?? '' ?>" required>
    </label>

    <label>Description :
        <textarea name="description" required><?= $product['description'] ?? '' ?></textarea>
    </label>

    <label>Prix :
        <input type="number" step="0.01" name="price" value="<?= $product['price'] ?? '' ?>" required>
    </label>

    <label>Stock :
        <input type="number" name="quantity_in_stock" value="<?= $product['quantity_in_stock'] ?? '' ?>" required>
    </label>

    <label>Categorie :
        <input type="text" name="category" value="<?= $product['category'] ?? '' ?>">
    </label>

    <button type="submit"><?= $product ? "Modifier" : "Ajouter" ?></button>
</form>

<a href="admin_product.php" class="btn">Retour a la liste</a>

</body>
</html>
