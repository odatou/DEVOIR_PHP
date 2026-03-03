<?php
session_start();

$id = $_GET['id'] ?? null;

if ($id && isset($_SESSION['cart'][$id])) {
    unset($_SESSION['cart'][$id]);
}

// Redirect tounen nan cart.php
header("Location: cart.php");
exit;
