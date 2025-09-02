<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/roles.php';
require_once __DIR__.'/../includes/db.php';
require_login(); 
require_role('admin');

$from = $_GET['from'] ?? date("Y-m-01");
$to   = $_GET['to'] ?? date("Y-m-d");

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=report_" . $from . "_to_" . $to . ".xls");

echo "Order ID\tCustomer\tTotal\tPayment Status\tDate\n";

$stmt = $pdo->prepare("
    SELECT o.id, u.name AS customer, o.total, o.payment_status, o.created_at
    FROM orders o
    LEFT JOIN users u ON u.id=o.user_id
    WHERE o.created_at BETWEEN ? AND ? AND o.payment_status='paid'
    ORDER BY o.created_at DESC
");
$stmt->execute([$from." 00:00:00", $to." 23:59:59"]);

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo $row['id']."\t".$row['customer']."\t".$row['total']."\t".$row['payment_status']."\t".$row['created_at']."\n";
}
exit;
?>
