<?php
session_start();
require 'config.php';

//  REcupErer ID et quantite
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? null;
    $quantity = $_POST['quantity'] ?? 1;
} else {
    $id = $_GET['id'] ?? null;
    $quantity = $_GET['quantity'] ?? 1;
}

// Verifier que ID est valide
if (!$id) {
    header("Location: index.php");
    exit;
}

// Recuperer produit depuis DB
$product = getProductById($pdo, $id);
if (!$product) {
    header("Location: index.php");
    exit;
}

//  Ajouter au panier 
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if (isset($_SESSION['cart'][$id])) {
    $_SESSION['cart'][$id]['quantity'] += $quantity;
} else {
    $_SESSION['cart'][$id] = [
        'name' => $product['name'],
        'price' => $product['price'],
        'quantity' => $quantity
    ];
}

//  Redirection vers le panier 
header("Location: cart.php");
exit;
