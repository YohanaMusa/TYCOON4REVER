<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/roles.php';
require_once __DIR__.'/../includes/helpers.php';
require_once __DIR__.'/../includes/db.php';
require_login(); 
require_role('staff');

// Orders za karibuni
$orders = $pdo->query("
    SELECT o.*, u.name AS customer_name
    FROM orders o 
    JOIN users u ON u.id = o.user_id
    ORDER BY o.id DESC 
    LIMIT 10
")->fetchAll();

// Messages za karibuni
$messages = $pdo->query("
    SELECT id, order_id, message, created_at, is_read
    FROM messages
    ORDER BY id DESC
    LIMIT 10
")->fetchAll();

// Report fupi
$report = $pdo->query("
    SELECT order_status, COUNT(*) as total
    FROM orders
    GROUP BY order_status
")->fetchAll();

// Majukumu
$tasks = [
    "Kukagua orders mpya na kuzipanga.",
    "Kuweka order kwenye status sahihi (processing, ready, completed).",
    "Kuwasiliana na admin kuhusu changamoto.",
    "Kusoma na kujibu messages za wateja.",
    "Kuhakikisha bidhaa zilizo tayari zimekabidhiwa mteja.",
    "Kutoa ripoti fupi kwa admin mwisho wa siku."
];

include __DIR__.'/../includes/header.php';
?>

<!-- Bootstrap + Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">

<style>
  /* Sidebar Styles */
  .bg-dark {
    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;
    width: 250px;
    z-index: 1000;
    box-shadow: 4px 0px 15px rgba(0, 0, 0, 0.1);
    background-color: #2c3e50; /* Rangi ya sidebar */
    color: white;
    height: 100vh;
  }

  .nav-link {
    color: white;
    padding: 1rem;
    transition: background-color 0.3s ease;
  }

  .nav-link:hover {
    background-color: #1abc9c; /* Rangi ya mabadiliko kwenye hover */
  }

  .nav-link.active {
    background-color: #1abc9c;
    color: white;
  }

  /* Main Content */
  .flex-grow-1 {
    margin-left: 250px; 
    height: 100vh;
    overflow-y: auto;
    background-color: #f4f4f9;
    padding-bottom: 60px;
  }

  .sidebar-content {
    display: none; /* Hii inazuia maudhui ya sidebar kuonekana kwanza */
  }

  .sidebar-content.show {
    display: block;
    animation: fadeIn 0.5s ease-in-out;
  }

  /* Transition for fade-in effect */
  @keyframes fadeIn {
    from {
      opacity: 0;
    }
    to {
      opacity: 1;
    }
  }

  .card-body {
    padding: 2rem;
    font-family: 'Arial', sans-serif;
    overflow-y: auto;
    max-height: 300px;
  }

  .table-hover tbody tr:hover {
    background-color: #f1f1f1;
  }

  /* Footer */
  footer {
    position: relative;
    z-index: 500;
    padding-top: 20px;
    background-color: #f8f9fa;
    color: #212529;
    text-align: center;
    border-top: 1px solid #e9ecef;
  }
</style>

<div class="d-flex">
  <!-- Sidebar -->
  <div class="bg-dark text-white p-3 vh-100" style="width: 250px;">
    <h4 class="text-center mb-4"><i class="bi bi-shop"></i> Staff Panel</h4>
    <ul class="nav nav-pills flex-column mb-auto">
      <li class="nav-item">
        <a href="#" class="nav-link text-white active" id="dashboardLink" onclick="toggleContent('dashboard')"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
      </li>
      <li>
        <a href="#" class="nav-link text-white" id="ordersLink" onclick="toggleContent('orders')"><i class="bi bi-basket me-2"></i> Orders</a>
      </li>
      <li>
        <a href="#" class="nav-link text-white" id="messagesLink" onclick="toggleContent('messages')"><i class="bi bi-chat-dots me-2"></i> Messages</a>
      </li>
      <li>
        <a href="#" class="nav-link text-white" id="reportsLink" onclick="toggleContent('reports')"><i class="bi bi-bar-chart-line me-2"></i> Reports</a>
      </li>
      <li>
        <a href="#" class="nav-link text-white" id="profileLink" onclick="toggleContent('profile')"><i class="bi bi-person me-2"></i> Profile</a>
      </li>
    
    </ul>
  </div>

  <!-- Main Content -->
  <div class="flex-grow-1 bg-light">
    <nav class="navbar navbar-light bg-white shadow-sm px-3">
      <span class="navbar-brand mb-0 h5">📊 Staff Dashboard</span>
    </nav>

    <div class="container-fluid p-4">
      <div id="dashboard" class="sidebar-content show">
      <!-- Bootstrap CSS Link -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Custom CSS Styles -->
<style>
  .dashboard-welcome {
    background: linear-gradient(145deg, #6a11cb, #2575fc); /* Gradient background */
    color: white;
    border-radius: 10px;
    padding: 30px;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    text-align: center;
  }

  .dashboard-welcome h5 {
    font-size: 2rem;
    font-weight: bold;
    margin-bottom: 15px;
  }

  .dashboard-welcome p {
    font-size: 1.1rem;
    line-height: 1.6;
  }

  .dashboard-welcome .btn {
    background-color: #2575fc;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 50px;
    font-weight: bold;
    margin-top: 20px;
    transition: all 0.3s ease;
  }

  .dashboard-welcome .btn:hover {
    background-color: #6a11cb;
    transform: translateY(-5px);
  }
</style>

<!-- Content HTML -->
<div class="dashboard-welcome">
  <h5 class="fw-bold">Karibu kwenye Dashboard ya Timu!</h5>
  <p>Kwa umoja wetu, tunaweza kufikia malengo makubwa. Tunathamini mchango wako na tunaamini utaendelea kuleta mafanikio kwa kampuni yetu!</p>
  <!-- Action Button (optional) -->
  <a href="#" class="btn">Endelea</a>
</div>

<!-- Bootstrap JS (Optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

      </div>

      <div id="orders" class="sidebar-content">
        <h5>🛒 Recent Orders</h5>
        <!-- Orders Table Code Goes Here -->
      </div>

      <div id="messages" class="sidebar-content">
        <h5>📩 Recent Messages</h5>
        <ul class="list-group">
          <?php foreach($messages as $msg): ?>
            <li class="list-group-item">
              <strong>Order #<?= e($msg['order_id']) ?>:</strong> <?= e($msg['message']) ?>
              <small class="text-muted float-end"><?= e($msg['created_at']) ?></small>
              <span class="badge <?= $msg['is_read'] ? 'bg-success' : 'bg-warning' ?> float-end ms-2"><?= $msg['is_read'] ? 'Read' : 'Unread' ?></span>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div id="reports" class="sidebar-content">
        <h5>📊 Order Report</h5>
        <canvas id="pieChart"></canvas>
      </div>

      <div id="profile" class="sidebar-content">
        <h5>👤 Profile</h5>
        <!-- Profile Code Goes Here -->
      </div>
    </div>
  </div>
</div>

<!-- JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  // Toggle visibility of content based on sidebar selection
  function toggleContent(contentId) {
    // Hide all content
    let contentElements = document.querySelectorAll('.sidebar-content');
    contentElements.forEach(function(element) {
      element.classList.remove('show');
    });

    // Show the selected content
    document.getElementById(contentId).classList.add('show');

    // Highlight the active link
    let links = document.querySelectorAll('.nav-link');
    links.forEach(function(link) {
      link.classList.remove('active');
    });
    document.getElementById(contentId + 'Link').classList.add('active');
  }

  // Pie Chart for Order Report
  const labels = <?= json_encode(array_column($report, 'order_status')) ?>;
  const data = <?= json_encode(array_column($report, 'total')) ?>;

  new Chart(document.getElementById('pieChart'), {
    type: 'pie',
    data: {
      labels: labels,
      datasets: [{
        data: data,
        backgroundColor: ['#0d6efd','#198754','#ffc107','#dc3545','#6f42c1']
      }]
    },
    options: {
      plugins: { 
        legend: { position: 'bottom' }
      }
    }
  });
</script>

<?php?>
