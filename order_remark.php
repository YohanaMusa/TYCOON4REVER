<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/roles.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/csrf.php';

require_login();
require_role('staff'); // ni staff pekee anaweza kuacha remark

if (is_post()) {
    verify_csrf();
    $order_id = (int)($_POST['order_id'] ?? 0);
    $remark = trim($_POST['remark'] ?? '');

    if ($order_id > 0 && $remark !== '') {
        $stmt = $pdo->prepare("INSERT INTO order_remarks (order_id, remark, created_at) VALUES (?, ?, NOW())");
        $stmt->execute([$order_id, $remark]);
    }
}

header("Location: ../staff/dashboard.php");
exit;
