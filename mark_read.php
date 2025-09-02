<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/roles.php';
require_once __DIR__.'/../includes/db.php';
require_once __DIR__.'/../includes/csrf.php';
require_login(); 
require_role('staff');

if($_SERVER['REQUEST_METHOD']==='POST'){
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    $pdo->prepare("UPDATE messages SET is_read=1 WHERE id=?")->execute([$id]);
}
header("Location: dashboard.php");
exit;
