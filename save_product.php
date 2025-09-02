<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/roles.php';
require_once __DIR__.'/../includes/db.php';
require_once __DIR__.'/../includes/helpers.php';

require_login();
require_role('admin');

// Pokea data kutoka form
$name       = trim($_POST['name'] ?? '');
$price      = floatval($_POST['price'] ?? 0);
$category   = intval($_POST['category_id'] ?? 0);
$status     = $_POST['status'] ?? 'inactive';
$imageName  = null;

// Upload image kama ipo
if (!empty($_FILES['image']['name'])) {
    $targetDir = __DIR__ . '/../uploads/';
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }
    $imageName = time() . '_' . basename($_FILES['image']['name']);
    $targetFile = $targetDir . $imageName;
    move_uploaded_file($_FILES['image']['tmp_name'], $targetFile);
}

// Hifadhi product
$stmt = $pdo->prepare("
    INSERT INTO products (name, price, category_id, status, image, created_at) 
    VALUES (:name, :price, :category_id, :status, :image, NOW())
");
$stmt->execute([
    ':name'        => $name,
    ':price'       => $price,
    ':category_id' => $category,
    ':status'      => $status,
    ':image'       => $imageName
]);

// Rudisha kwenye product list
header("Location: products.php");
exit;
