<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/roles.php';
require_once __DIR__.'/../includes/helpers.php';
require_once __DIR__.'/../includes/db.php';
require_login(); 
require_role('admin');

// Date filter
$from = $_GET['from'] ?? date("Y-m-01"); 
$to   = $_GET['to']   ?? date("Y-m-d");

// Total revenue & orders
$stmt = $pdo->prepare("SELECT IFNULL(SUM(total),0) AS revenue, COUNT(*) AS orders
                       FROM orders 
                       WHERE payment_status='paid' AND created_at BETWEEN ? AND ?");
$stmt->execute([$from." 00:00:00", $to." 23:59:59"]);
$report = $stmt->fetch();

// Daily revenue trend
$stmt = $pdo->prepare("
  SELECT DATE(created_at) as day, SUM(total) as daily_revenue
  FROM orders
  WHERE payment_status='paid' AND created_at BETWEEN ? AND ?
  GROUP BY DATE(created_at)
  ORDER BY day ASC
");
$stmt->execute([$from." 00:00:00", $to." 23:59:59"]);
$dailyData = $stmt->fetchAll();

// Prepare chart data
$days = [];
$revenues = [];
foreach ($dailyData as $d) {
  $days[] = $d['day'];
  $revenues[] = $d['daily_revenue'];
}

// Top products
$stmt = $pdo->prepare("
  SELECT p.name, SUM(oi.quantity) AS qty
  FROM order_items oi
  JOIN orders o ON o.id = oi.order_id
  JOIN products p ON p.id = oi.product_id
  WHERE o.created_at BETWEEN ? AND ? AND o.payment_status='paid'
  GROUP BY p.id, p.name
  ORDER BY qty DESC
  LIMIT 6
");
$stmt->execute([$from." 00:00:00", $to." 23:59:59"]);
$topProducts = $stmt->fetchAll();

$productNames = [];
$productQtys = [];
foreach ($topProducts as $p) {
  $productNames[] = $p['name'];
  $productQtys[] = $p['qty'];
}

// --- AUTO ANALYSIS ---
$revenue = $report['revenue'];
$orders  = $report['orders'];
$analysis = "";
$advice   = "";

if ($revenue == 0 && $orders == 0) {
    $analysis = "Hakuna mauzo yaliyorekodiwa katika kipindi hiki.";
    $advice   = "Tathmini mikakati ya biashara, weka promosheni na ongeza wateja.";
} elseif ($revenue < 500000) {
    $analysis = "Biashara ipo chini kwa sasa, mauzo ni madogo.";
    $advice   = "Ongeza matangazo, ongeza bidhaa mpya na punguza gharama zisizo za lazima.";
} elseif ($revenue >= 500000 && $revenue < 2000000) {
    $analysis = "Biashara ipo katika kiwango cha wastani.";
    $advice   = "Endelea kuboresha huduma na kuimarisha mahusiano na wateja kuongeza uaminifu.";
} else {
    $analysis = "Biashara ipo juu na inaonyesha ukuaji mzuri.";
    $advice   = "Endelea kuwekeza katika matangazo, panua bidhaa na huduma mpya kudumisha ukuaji.";
}

include __DIR__.'/../includes/header.php';
?>

<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold"><i class="fa fa-chart-line text-primary"></i> Reports Dashboard</h2>
  </div>

  <!-- Filter -->
  <form method="get" class="card shadow-sm p-3 mb-4">
    <div class="row g-3 align-items-end">
      <div class="col-md-4">
        <label class="form-label fw-semibold">From</label>
        <input type="date" name="from" value="<?= e($from) ?>" class="form-control">
      </div>
      <div class="col-md-4">
        <label class="form-label fw-semibold">To</label>
        <input type="date" name="to" value="<?= e($to) ?>" class="form-control">
      </div>
      <div class="col-md-4 d-flex gap-2">
        <button type="submit" class="btn btn-primary flex-fill">
          <i class="fa fa-search"></i> Apply
        </button>
        <a href="export_excel.php?from=<?= e($from) ?>&to=<?= e($to) ?>" class="btn btn-success">
          <i class="fa fa-file-excel"></i>
        </a>
        <a href="export_pdf.php?from=<?= e($from) ?>&to=<?= e($to) ?>" class="btn btn-danger">
          <i class="fa fa-file-pdf"></i>
        </a>
      </div>
    </div>
  </form>

  <!-- Summary Cards -->
  <div class="row g-4 mb-4">
    <div class="col-md-6">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <i class="fa fa-dollar-sign fa-2x text-success mb-2"></i>
          <h5 class="fw-bold">Total Revenue</h5>
          <p class="fs-3 text-success mb-0">$<?= money($report['revenue']) ?></p>
        </div>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card shadow-sm border-0 h-100">
        <div class="card-body text-center">
          <i class="fa fa-shopping-cart fa-2x text-primary mb-2"></i>
          <h5 class="fw-bold">Total Orders</h5>
          <p class="fs-3 text-primary mb-0"><?= e($report['orders']) ?></p>
        </div>
      </div>
    </div>
  </div>

  <!-- Charts -->
  <div class="row g-4 mb-4">
    <div class="col-lg-8">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h5 class="fw-bold mb-3"><i class="fa fa-chart-area text-info"></i> Revenue Trend</h5>
          <canvas id="revenueChart" height="120"></canvas>
        </div>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="card shadow-sm border-0">
        <div class="card-body">
          <h5 class="fw-bold mb-3"><i class="fa fa-chart-pie text-warning"></i> Top Products</h5>
          <canvas id="productsChart" height="200"></canvas>
        </div>
      </div>
    </div>
  </div>

  <!-- Table -->
  <div class="card shadow-sm border-0 mb-4">
    <div class="card-body">
      <h5 class="fw-bold mb-3"><i class="fa fa-box text-secondary"></i> Top Selling Products</h5>
      <table class="table table-hover align-middle">
        <thead class="table-dark">
          <tr>
            <th>Product</th>
            <th class="text-end">Quantity Sold</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach($topProducts as $p): ?>
            <tr>
              <td><?= e($p['name']) ?></td>
              <td class="text-end fw-bold"><?= e($p['qty']) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- AUTO ANALYSIS SECTION -->
  <div class="card shadow-sm border-0">
    <div class="card-body">
      <h5 class="fw-bold mb-3"><i class="fa fa-lightbulb text-success"></i> Maelezo ya Kiuchambuzi</h5>
      <p class="mb-2"><strong>Status:</strong> <?= e($analysis) ?></p>
      <p class="mb-0"><strong>Ushauri:</strong> <?= e($advice) ?></p>
    </div>
  </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
      labels: <?= json_encode($days) ?>,
      datasets: [{
        label: 'Daily Revenue ($)',
        data: <?= json_encode($revenues) ?>,
        borderColor: '#0d6efd',
        backgroundColor: 'rgba(13,110,253,0.2)',
        borderWidth: 2,
        tension: 0.4,
        fill: true,
        pointRadius: 4,
        pointBackgroundColor: '#0d6efd'
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { display: false } },
      scales: { y: { beginAtZero: true } }
    }
  });

  new Chart(document.getElementById('productsChart'), {
    type: 'doughnut',
    data: {
      labels: <?= json_encode($productNames) ?>,
      datasets: [{
        data: <?= json_encode($productQtys) ?>,
        backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545','#20c997','#6f42c1']
      }]
    },
    options: {
      responsive: true,
      plugins: { legend: { position: 'bottom' } }
    }
  });
</script>

<?php include __DIR__.'/../includes/footer.php'; ?>
