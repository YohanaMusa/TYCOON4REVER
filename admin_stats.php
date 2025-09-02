<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/roles.php';
require_login();
require_role('admin');
include __DIR__.'/../includes/header.php';
include __DIR__.'/../includes/navbar.php';

// Fetch sales data from DB
$stmt = $pdo->query("SELECT DATE_FORMAT(created_at,'%Y-%m') as month, SUM(total) as revenue FROM orders GROUP BY month ORDER BY month");
$sales = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt2 = $pdo->query("SELECT payment_method, COUNT(*) as cnt FROM orders GROUP BY payment_method");
$payments = $stmt2->fetchAll(PDO::FETCH_ASSOC);

$stmt3 = $pdo->query("SELECT DATE_FORMAT(created_at,'%Y-%u') as week, COUNT(*) as orders FROM orders GROUP BY week ORDER BY week");
$orders = $stmt3->fetchAll(PDO::FETCH_ASSOC);
?>
<div class="container py-4">
  <h2 class="mb-4 text-primary"><i class="fas fa-chart-line"></i> Admin Statistics</h2>
  <div class="row g-4">
    <div class="col-md-6">
      <div class="card shadow p-3">
        <h5 class="text-center">Monthly Revenue</h5>
        <canvas id="salesChart"></canvas>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card shadow p-3">
        <h5 class="text-center">Orders by Payment Method</h5>
        <canvas id="paymentChart"></canvas>
      </div>
    </div>
    <div class="col-md-12">
      <div class="card shadow p-3 mt-4">
        <h5 class="text-center">Orders per Week</h5>
        <canvas id="orderChart"></canvas>
      </div>
    </div>
  </div>
</div>

<!-- Offline Chart.js -->
<script src="../assets/chart.min.js"></script>
<script>
// Sales Data
const salesLabels = <?php echo json_encode(array_column($sales,'month')); ?>;
const salesData = <?php echo json_encode(array_column($sales,'revenue')); ?>;

// Payment Data
const paymentLabels = <?php echo json_encode(array_column($payments,'payment_method')); ?>;
const paymentData = <?php echo json_encode(array_column($payments,'cnt')); ?>;

// Orders Data
const orderLabels = <?php echo json_encode(array_column($orders,'week')); ?>;
const orderData = <?php echo json_encode(array_column($orders,'orders')); ?>;

// Charts
new Chart(document.getElementById('salesChart'), {
    type: 'bar',
    data: { labels: salesLabels, datasets: [{ label: 'Revenue', data: salesData, backgroundColor: 'rgba(0,123,255,0.7)' }] }
});

new Chart(document.getElementById('paymentChart'), {
    type: 'pie',
    data: { labels: paymentLabels, datasets: [{ data: paymentData, backgroundColor: ['#007bff','#28a745','#ffc107','#dc3545'] }] }
});

new Chart(document.getElementById('orderChart'), {
    type: 'line',
    data: { labels: orderLabels, datasets: [{ label: 'Orders', data: orderData, borderColor: '#007bff', fill: false }] }
});
</script>
<?php include __DIR__.'/../includes/footer.php'; ?>
