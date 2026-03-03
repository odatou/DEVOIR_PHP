<?php
session_start();
$cart = $_SESSION['cart'] ?? [];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Panier</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<h1> Votre Panier</h1>

<?php if (empty($cart)): ?>
    <p>Votre panier est vide.</p>
    <a class="btn" href="index.php"> Retour a la boutique</a>
<?php else: ?>
    <form method="post" action="update_cart.php">
        <table>
            <tr>
                <th>Produit</th>
                <th>Prix</th>
                <th>Quantite</th>
                <th>Total</th>
                <th>Actions</th>
            </tr>

            <?php
            $grandTotal = 0;
            foreach ($cart as $id => $item):
                $total = $item['price'] * $item['quantity'];
                $grandTotal += $total;
            ?>
            <tr>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= number_format($item['price'], 2) ?> $</td>
                <td>
                    <input type="number" name="quantities[<?= $id ?>]" value="<?= $item['quantity'] ?>" min="1">
                </td>
                <td><?= number_format($total, 2) ?> $</td>
                <td>
                    <a class="btn" href="remove_to_cart.php?id=<?= $id ?>" onclick="return confirm('Supprimer cet article ?');">Supprimer</a>
                </td>
            </tr>
            <?php endforeach; ?>

            <tr>
                <td colspan="3" style="text-align:right;"><strong>Total general :</strong></td>
                <td colspan="2"><strong><?= number_format($grandTotal, 2) ?> $</strong></td>
            </tr>
        </table>

        
    </form>

    <a class="btn" href="checkout.php">Passer a la caisse</a>
    <a class="btn" href="index.php"> Continuer vos achats</a>
<?php endif; ?>

</body>
</html>
