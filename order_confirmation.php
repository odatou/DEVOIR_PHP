<?php
require 'config.php';

$orderId = $_GET['id'] ?? null;

if (!$orderId) {
    header("Location: index.php");
    exit;
}

// Recuperer commande
$stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
$stmt->execute([$orderId]);
$order = $stmt->fetch();

if (!$order) {
    die("Commande introuvable !");
}

// Recuperer items
$stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
$stmt->execute([$orderId]);
$items = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Confirmation commande</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Commande confirmee !</h1>

<p>
    Merci <strong><?= htmlspecialchars($order['customer_name']) ?></strong>, A bientot !
</p>

<p>
    Total :
<strong><?= number_format($order['total_price'], 2) ?> $</strong>
</p>

<h2>Details de la commande :</h2>

<ul>
<?php foreach ($items as $item): ?>
<li>
<?= htmlspecialchars($item['product_name']) ?>
    x <?= $item['quantity'] ?>

<?= number_format($item['unit_price'] * $item['quantity'], 2) ?> $
</li>
<?php endforeach; ?>
</ul>

<a href="index.php"> Retour a la boutique</a>

</body>
</html>
