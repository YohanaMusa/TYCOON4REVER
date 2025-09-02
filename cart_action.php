<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header('Content-Type: application/json');

// Ensure cart exists
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$action = $_POST['action'] ?? null;
$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
$qty = isset($_POST['qty']) ? (int)$_POST['qty'] : 1;

switch ($action) {
    case 'add':
        if ($id > 0) {
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id] += $qty;
            } else {
                $_SESSION['cart'][$id] = $qty;
            }
        }
        break;

    case 'update':
        if ($id > 0 && $qty > 0) {
            $_SESSION['cart'][$id] = $qty;
        }
        break;

    case 'remove':
        if ($id > 0 && isset($_SESSION['cart'][$id])) {
            unset($_SESSION['cart'][$id]);
        }
        break;
}

// Count total items in cart
$cartCount = 0;
foreach ($_SESSION['cart'] as $q) {
    $cartCount += (int)$q;
}

echo json_encode([
    "success" => true,
    "cartCount" => $cartCount
]);
