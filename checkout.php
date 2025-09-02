<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/helpers.php';
require_once __DIR__.'/../includes/db.php';
require_login();

$cart = $_SESSION['cart'] ?? [];
if (!$cart) { header('Location: cart.php'); exit; }

$error = '';
$total  = 0.0;
$prices = [];
$names  = [];

$ids = array_map('intval', array_keys($cart));
if (!empty($ids)) {
  $placeholders = implode(',', array_fill(0, count($ids), '?'));
  $stmt = $pdo->prepare("SELECT id, name, price FROM products WHERE id IN ($placeholders)");
  $stmt->execute($ids);
  $rows = $stmt->fetchAll();
  foreach ($rows as $r) {
    $prices[$r['id']] = (float)$r['price'];
    $names[$r['id']]  = $r['name'];
  }
}
foreach ($cart as $pid => $qty) {
  $total += ($prices[$pid] ?? 0) * (int)$qty;
}

// ==== PROCESS ORDER ====
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $pm = $_POST['payment_method'] ?? 'cod';

  $allowed = ['mpesa','tigopesa','airtelmoney','halopesa','crdb','nmb','nbc','stanbic','equity','dtb','cod'];
  if (!in_array($pm, $allowed, true)) $pm = 'cod';

  $pdo->beginTransaction();
  try {
    $st = $pdo->prepare('INSERT INTO orders (user_id,total,payment_method) VALUES (?,?,?)');
    $st->execute([current_user()['id'], $total, $pm]);
    $oid = $pdo->lastInsertId();

    $stItem = $pdo->prepare('INSERT INTO order_items (order_id,product_id,quantity,price) VALUES (?,?,?,?)');
    $stStock = $pdo->prepare('UPDATE products SET stock = GREATEST(stock - ?, 0) WHERE id = ?');

    foreach ($cart as $pid => $qty) {
      $unit = $prices[$pid] ?? 0;
      $stItem->execute([$oid, $pid, (int)$qty, $unit]);
      $stStock->execute([(int)$qty, $pid]);
    }

    $pdo->commit();
    $_SESSION['cart'] = [];
    header('Location: orders.php?placed=1'); exit;
  } catch (Exception $e) {
    $pdo->rollBack();
    $error = 'Failed to place order.';
  }
}

include __DIR__.'/../includes/header.php';
?>

<style>
  .checkout-card { border: none; border-radius: 20px; overflow: hidden; }
  .checkout-card .card-body { padding: 2.5rem; }
  .summary-box { background: #f8f9fa; border-radius: 14px; border: 1px solid #e5e7eb; }
  .summary-line { border-bottom: 1px dashed #ddd; }
  .summary-line:last-child { border-bottom: none; }
  .total-row { font-size: 1.2rem; }
  .btn-success { border-radius: 14px; font-weight: 600; }
  .form-select { border-radius: 12px; }
  .payment-option { display: flex; align-items: center; gap: 10px; padding: 8px; }
  .payment-option img { width: 28px; height: 28px; object-fit: contain; }
</style>

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
      <div class="card shadow-lg checkout-card">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between mb-4">
            <h2 class="fw-bold text-primary mb-0">
              <i class="fa fa-credit-card"></i> Checkout
            </h2>
            <a href="cart.php" class="btn btn-outline-secondary rounded-pill">
              <i class="fa fa-arrow-left"></i> Back to Cart
            </a>
          </div>

          <?php if ($error): ?>
            <div class="alert alert-danger"><i class="fa fa-times-circle"></i> <?= e($error) ?></div>
          <?php endif; ?>

          <form method="post" class="row g-4">

            <!-- Payment Method -->
            <div class="col-12">
              <label class="form-label fw-semibold">Choose Payment Method</label>
              <select class="form-select form-select-lg" name="payment_method" required>
                <optgroup label="📱 Mobile Money">
                  <option value="mpesa" data-icon="assets/payment/mpesa.png">M-Pesa (Vodacom)</option>
                  <option value="tigopesa" data-icon="assets/payment/tigopesa.png">Tigo Pesa</option>
                  <option value="airtelmoney" data-icon="assets/payment/airtel.png">Airtel Money</option>
                  <option value="halopesa" data-icon="assets/payment/halopesa.png">HaloPesa</option>
                </optgroup>
                <optgroup label="🏦 Tanzanian Banks">
                  <option value="crdb" data-icon="assets/payment/crdb.png">CRDB Bank</option>
                  <option value="nmb" data-icon="assets/payment/nmb.png">NMB Bank</option>
                  <option value="nbc" data-icon="assets/payment/nbc.png">NBC Bank</option>
                  <option value="stanbic" data-icon="assets/payment/stanbic.png">Stanbic Bank</option>
                  <option value="equity" data-icon="assets/payment/equity.png">Equity Bank</option>
                  <option value="dtb" data-icon="assets/payment/dtb.png">DTB Bank</option>
                </optgroup>
                <optgroup label="💵 Cash">
                  <option value="cod" data-icon="assets/payment/cash.png">Cash on Delivery (COD)</option>
                </optgroup>
              </select>
              <div class="method-help mt-2 text-muted small">
                Malipo yatathibitishwa kupitia namba yako au benki uliyochagua.
              </div>
            </div>

            <!-- Order Summary -->
            <div class="col-12">
              <div class="p-3 p-md-4 summary-box">
                <h5 class="fw-bold mb-3"><i class="fa fa-receipt"></i> Order Summary</h5>

                <?php foreach ($cart as $pid => $qty): 
                  $name = $names[$pid] ?? ('Item #'.(int)$pid);
                  $unit = $prices[$pid] ?? 0;
                  $line = $unit * (int)$qty;
                ?>
                  <div class="d-flex justify-content-between align-items-center py-2 summary-line">
                    <div>
                      <div class="fw-semibold"><?= e($name) ?></div>
                      <div class="text-muted small"><?= (int)$qty ?> × TZS <?= number_format($unit, 2) ?></div>
                    </div>
                    <div class="fw-semibold">TZS <?= number_format($line, 2) ?></div>
                  </div>
                <?php endforeach; ?>

                <div class="d-flex justify-content-between align-items-center mt-3 total-row">
                  <span class="fw-bold">Total</span>
                  <span class="fw-bold text-success">TZS <?= number_format($total, 2) ?></span>
                </div>
              </div>
            </div>

            <!-- Place Order -->
            <div class="col-12">
              <button class="btn btn-success w-100 py-3 shadow-sm">
                <i class="fa fa-check-circle me-2"></i> Place Order
              </button>
            </div>
          </form>

        </div>
      </div>
    </div>
  </div>
</div>

<?php include __DIR__.'/../includes/footer.php'; ?>
