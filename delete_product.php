<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/roles.php';
require_once __DIR__.'/../includes/db.php';
require_login(); require_role('admin');

$id = (int)($_GET['id'] ?? 0);
if($id){
  $stmt = $pdo->prepare("UPDATE products SET deleted_at=NOW() WHERE id=?");
  $stmt->execute([$id]);
}
header("Location: products.php");
exit;
?>
