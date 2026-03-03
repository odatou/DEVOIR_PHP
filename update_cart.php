<?php
session_start();

// Update quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['quantities'])) {
    foreach ($_POST['quantities'] as $id => $qty) {
        $qty = max(1, intval($qty)); // pa kite quantity negatif oswa 0
        if (isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id]['quantity'] = $qty;
        }
    }
}

// Redirect tounen nan cart.php
header("Location: cart.php");
exit;
