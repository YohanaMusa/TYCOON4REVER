<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/roles.php';
require_once __DIR__.'/../includes/db.php';
require_once __DIR__.'/../includes/fpdf.php';


require_login(); 
require_role('admin');

$from = $_GET['from'] ?? date("Y-m-01");
$to   = $_GET['to'] ?? date("Y-m-d");

$stmt = $pdo->prepare("
    SELECT o.id, u.name AS customer, o.total, o.payment_status, o.created_at
    FROM orders o
    LEFT JOIN users u ON u.id=o.user_id
    WHERE o.created_at BETWEEN ? AND ? AND o.payment_status='paid'
    ORDER BY o.created_at DESC
");
$stmt->execute([$from." 00:00:00", $to." 23:59:59"]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);
$pdf->Cell(0,10,"Sales Report ($from to $to)",0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','B',12);
$pdf->Cell(20,10,"ID",1);
$pdf->Cell(60,10,"Customer",1);
$pdf->Cell(30,10,"Total",1);
$pdf->Cell(40,10,"Status",1);
$pdf->Cell(40,10,"Date",1);
$pdf->Ln();

$pdf->SetFont('Arial','',11);
foreach($rows as $r){
    $pdf->Cell(20,10,$r['id'],1);
    $pdf->Cell(60,10,utf8_decode($r['customer']),1);
    $pdf->Cell(30,10,"$".$r['total'],1);
    $pdf->Cell(40,10,$r['payment_status'],1);
    $pdf->Cell(40,10,$r['created_at'],1);
    $pdf->Ln();
}

$pdf->Output("D","report_{$from}_to_{$to}.pdf");
exit;
?>
