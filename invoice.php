<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/helpers.php';
require_once __DIR__.'/../includes/db.php';
require_login();

$id = (int)($_GET['id'] ?? 0);
$st=$pdo->prepare('SELECT o.*, u.name, u.email FROM orders o JOIN users u ON u.id=o.user_id WHERE o.id=? AND o.user_id=?');
$st->execute([$id,current_user()['id']]);
$o=$st->fetch();
if(!$o){ http_response_code(404); die('Order not found'); }

$its=$pdo->prepare('SELECT oi.*, p.name FROM order_items oi JOIN products p ON p.id=oi.product_id WHERE order_id=?');
$its->execute([$id]);
$items=$its->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Invoice #<?= e($o['id']) ?> - TYCOON4REVER</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

  <style>
    body { background:#f1f1f1; font-family:'Segoe UI', sans-serif; }
    .invoice-box {
      width: 1000px; margin: 20px auto; background: #fff;
      padding: 30px; border-radius: 15px;
      border: 3px solid #d4af37;
      box-shadow: 0 6px 20px rgba(0,0,0,0.12);
      font-size: 0.9rem; /* font ndogo kidogo */
    }
    .invoice-header { border-bottom: 2px solid #eee; margin-bottom: 15px; padding-bottom: 10px; }
    .company-logo img { max-height: 190px; object-fit: contain; max-width: 100%; }
    .company-name { font-size: 1.5rem; font-weight: 900; color: #000; margin-left: 15px; }
    .company-info { font-size: 0.8rem; color:#444; margin-top:4px; line-height: 1.3; }
    .table th { background: #000; color: #d4af37; font-size: 0.85rem; }
    .table td { font-size: 0.85rem; }
    .total-row th { text-align: right; font-size: 1rem; color:#000; }
    .signature-block { margin-top: 40px; display: flex; justify-content: space-between; align-items: flex-start; }
    .signature { width: 45%; text-align: center; }
    .signature-line { border-top: 2px solid #000; margin-top: 40px; padding-top: 5px; font-size: 1rem; font-weight: bold; color:#000; }
    .stamp-box img, .signature img { max-width: 150px; }
    @media print {
      .btn-print { display: none; }
      body { background: #fff; margin: 0; }
      .invoice-box { box-shadow: none; margin: 0; padding: 20px; }
      * { page-break-inside: avoid; } /* zuia kurasa mpya */
    }
  </style>
</head>
<body>
  <div class="invoice-box">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-start invoice-header">
      <div>
        <div class="d-flex align-items-center">
          <div class="company-logo">
            <img src="../assets/logo.png" alt="Company Logo">
          </div>
          <div class="company-name"></div>
        </div>
        <div class="company-info">
          <div><i class="fa fa-map-marker-alt text-warning"></i> MWANZA, BUCHOSA, KAHUNDA</div>
          <div><i class="fa fa-phone text-warning"></i> +255 625 191 177</div>
          <div><i class="fa fa-envelope text-warning"></i> yohanamusae5@gmail.com</div>
        </div>
      </div>
      <div class="text-end">
        <p class="mb-1"><strong>Invoice #<?= e($o['id']) ?></strong></p>
        <p class="mb-1">Date: <?= e($o['created_at']) ?></p>
        <p class="mb-0">Customer: <?= e($o['name']) ?> <br> <small class="text-muted"><?= e($o['email']) ?></small></p>
      </div>
    </div>

    <!-- Print button -->
    <div class="mb-3 text-end">
      <button class="btn btn-dark btn-print" onclick="window.print()">
        <i class="fa fa-download text-warning"></i> Download / Print
      </button>
    </div>

    <!-- Items Table -->
    <div class="table-responsive">
      <table class="table table-bordered align-middle table-sm">
        <thead>
          <tr>
            <th>Item</th>
            <th class="text-center">Qty</th>
            <th class="text-end">Price</th>
            <th class="text-end">Line</th>
          </tr>
        </thead>
        <tbody>
          <?php $total=0; foreach($items as $it): 
            $line=$it['price']*$it['quantity']; $total+=$line; ?>
            <tr>
              <td><?= e($it['name']) ?></td>
              <td class="text-center"><?= e($it['quantity']) ?></td>
              <td class="text-end">TSh <?= money($it['price']) ?></td>
              <td class="text-end">TSh <?= money($line) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr class="total-row">
            <th colspan="3">Total</th>
            <th class="text-end">TSh <?= money($total) ?></th>
          </tr>
        </tfoot>
      </table>
    </div>

    <!-- Payment -->
    <div class="mt-3">
      <p><strong>Payment:</strong> 
        <?= ucfirst(e($o['payment_method'])) ?>
        <span class="badge bg-<?= $o['payment_status']==='paid'?'success':'warning' ?>">
          <?= e($o['payment_status']) ?>
        </span>
      </p>
      <?php if(!empty($o['pickup_location'])): ?>
        <p><strong>Pickup Location:</strong> <?= e($o['pickup_location']) ?></p>
      <?php endif; ?>
    </div>

    <!-- Signature & Stamp -->
    <div class="signature-block">
      <div class="signature">
        <div class="stamp-box">
          <img src="../assets/stamp.png" alt="Company Stamp">
        </div>
      </div>
      <div class="signature">
        <img src="../assets/signature.png" alt="Signature">
        <div class="signature-line">NEEMA MUSSA ELISHA<br><small>CEO, TYCOON4REVER</small></div>
      </div>
    </div>

    <div class="text-center text-muted mt-4">
      <small>Thank you for shopping with <strong class="text-dark">TYCOON4REVER</strong>.</small>
    </div>
  </div>
</body>
</html>
