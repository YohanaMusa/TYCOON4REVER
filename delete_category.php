<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/roles.php';
require_once __DIR__.'/../includes/db.php';
require_once __DIR__.'/../includes/helpers.php';
require_once __DIR__.'/../admin/csrf.php';

require_login();
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add_product.php?error=bad_method');
    exit;
}

verify_csrf_token($_POST['csrf_token'] ?? '');

$id = isset($_POST['id']) ? (int)$_POST['id'] : 0;
if ($id <= 0) {
    header('Location: add_product.php?error=invalid');
    exit;
}

// Hakikisha category ipo
$stmt = $pdo->prepare("SELECT COUNT(*) FROM categories WHERE id = ?");
$stmt->execute([$id]);
if ($stmt->fetchColumn() == 0) {
    header('Location: add_product.php?error=not_found');
    exit;
}

// Kagua kama category inatumiwa
$chk = $pdo->prepare("SELECT COUNT(*) FROM products WHERE category_id = ?");
$chk->execute([$id]);
if ($chk->fetchColumn() > 0) {
    header('Location: add_product.php?error=in_use');
    exit;
}

// Futa
$del = $pdo->prepare("DELETE FROM categories WHERE id = ? LIMIT 1");
$del->execute([$id]);

header('Location: add_product.php?cat_deleted=1');
exit;
