<?php
session_start();
require 'config.php';

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    header("Location: index.php");
    exit;
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $address = trim($_POST['address'] ?? '');

    // Validation
    if (!$name) $errors[] = "Nom requis";
    if (!$email || !filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors[] = "Email valide requis";
    if (!$address) $errors[] = "Adresse requise";

    if (empty($errors)) {

        // Calcul total
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        // Insert order 
        $stmt = $pdo->prepare("
            INSERT INTO orders 
            (customer_name, customer_email, delivery_address, total_price)
            VALUES (?, ?, ?, ?)
        ");

        $stmt->execute([$name, $email, $address, $total]);

        $orderId = $pdo->lastInsertId();

        //  Insert order items 
        $stmtItem = $pdo->prepare("
            INSERT INTO order_items
            (order_id, product_id, product_name, quantity, unit_price)
            VALUES (?, ?, ?, ?, ?)
        ");

        foreach ($cart as $id => $item) {
            $stmtItem->execute([
                $orderId,
                $id,
                $item['name'],
                $item['quantity'],
                $item['price']
            ]);
        }

        // Vide panier
        $_SESSION['cart'] = [];

        header("Location: order_confirmation.php?id=" . $orderId);
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Checkout</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1>Checkout</h1>

<?php if ($errors): ?>
<ul style="color:red;">
<?php foreach ($errors as $e): ?>
<li><?= htmlspecialchars($e) ?></li>
<?php endforeach; ?>
</ul>
<?php endif; ?>

<form method="post">

<label>Nom:</label><br>
<input type="text" name="name"><br><br>

<label>Email:</label><br>
<input type="email" name="email"><br><br>

<label>Adresse:</label><br>
<textarea name="address"></textarea><br><br>

<button type="submit">Passer la commande</button>

</form>

</body>
</html>
