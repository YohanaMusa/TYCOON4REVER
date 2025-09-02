<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/roles.php';
require_once __DIR__ . '/../includes/helpers.php';
require_once __DIR__ . '/../includes/db.php';
require_login();
require_role('admin');

header('Content-Type: application/json');

// Latest 10 messages
$stmt = $pdo->query("
  SELECT m.id, m.message, m.created_at, m.order_id, u.name AS sender, m.is_read
  FROM messages m
  LEFT JOIN users u ON u.id = m.user_id
  ORDER BY m.id DESC
  LIMIT 10
");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Count unread
$unread = $pdo->query("SELECT COUNT(*) FROM messages WHERE is_read=0")->fetchColumn();

echo json_encode([
  "messages" => $rows,
  "unread" => $unread
]);
