<?php
// config.php

// --- Parametre connexion base de donne ---
$host = 'localhost';          // oswa IP si remote
$db   = 'shop';       // non baz done ou
$user = 'root';               // itilizatè MySQL
$pass = '';                   // modpas MySQL
$charset = 'utf8mb4';

//  DSN PDO 
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

//  OPTIONS PDO 
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // montre ere si gen
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // fetch associative array
    PDO::ATTR_EMULATE_PREPARES   => false,                  // sekirite prepared statements
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (PDOException $e) {
    // Log ere anndan server, montre mesaj jeneral pou itilizate
    error_log("Erreur DB: " . $e->getMessage());
    die("Erreur de connexion a la base de données.");
}


// FONKSYON REUTILIZAB


//  Fetch tout pwodwi
function getAllProducts($pdo) {
    $stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
    return $stmt->fetchAll();
}

//  Fetch yon sel pwodwi pa ID
function getProductById($pdo, $id) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute([':id' => $id]);
    return $stmt->fetch();
}

//  Ajoute yon nouvo order
function createOrder($pdo, $customer_name, $customer_email, $delivery_address, $total_price) {
    $stmt = $pdo->prepare("INSERT INTO orders (customer_name, customer_email, delivery_address, total_price) VALUES (:name, :email, :address, :total)");
    $stmt->execute([
        ':name' => $customer_name,
        ':email' => $customer_email,
        ':address' => $delivery_address,
        ':total' => $total_price
    ]);
    return $pdo->lastInsertId(); // retounen ID kòmand lan
}

//  Ajoute item nan order
function addOrderItem($pdo, $order_id, $product_id, $product_name, $quantity, $unit_price) {
    $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, quantity, unit_price) VALUES (:order_id, :product_id, :name, :qty, :price)");
    $stmt->execute([
        ':order_id' => $order_id,
        ':product_id' => $product_id,
        ':name' => $product_name,
        ':qty' => $quantity,
        ':price' => $unit_price
    ]);
}

//  Fetch orders ak detay
function getOrderWithItems($pdo, $order_id) {
    // Fetch order
    $stmtOrder = $pdo->prepare("SELECT * FROM orders WHERE id = :id");
    $stmtOrder->execute([':id' => $order_id]);
    $order = $stmtOrder->fetch();

    // Fetch items
    $stmtItems = $pdo->prepare("SELECT * FROM order_items WHERE order_id = :order_id");
    $stmtItems->execute([':order_id' => $order_id]);
    $order['items'] = $stmtItems->fetchAll();

    return $order;
}

?>
