<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/roles.php';
require_once __DIR__.'/../includes/helpers.php';
require_once __DIR__.'/../includes/db.php';
require_once __DIR__.'/../includes/csrf.php';

require_login();
require_role('admin');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);

    if ($id > 0) {
        // 1. Delete child records first
        $pdo->prepare("DELETE FROM order_items WHERE order_id=?")->execute([$id]);
        $pdo->prepare("DELETE FROM order_remarks WHERE order_id=?")->execute([$id]);
        $pdo->prepare("DELETE FROM messages WHERE order_id=?")->execute([$id]);

        // 2. Then delete the order itself
        $pdo->prepare("DELETE FROM orders WHERE id=?")->execute([$id]);
    }
}

header("Location: orders.php");
exit;
