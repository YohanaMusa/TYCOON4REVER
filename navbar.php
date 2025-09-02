<?php
// Hakikisha user ka-login
require_once __DIR__ . '/../includes/auth.php';
if(!isset($_SESSION['user'])) {
  header("Location: login.php");
  exit;
}

// Weka login time kwenye session mara ya kwanza tu
if(!isset($_SESSION['login_time'])){
  $_SESSION['login_time'] = time();
}

$user = $_SESSION['user']['name'] ?? 'User';
$loginTime = $_SESSION['login_time'];
?>

<nav class="navbar navbar-expand-lg navbar-dark bg-primary shadow-sm px-3 sticky-top">
  <a class="navbar-brand fw-bold" href="dashboard.php">
    <i class="fa-solid fa-store"></i> TYCOON4REVER
  </a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
    <span class="navbar-toggler-icon"></span>
  </button>

  <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav me-auto">
      <li class="nav-item">
        <a class="nav-link" href="dashboard.php"><i class="fa fa-home"></i> Dashboard</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="orders.php"><i class="fa fa-box"></i> Orders</a>
      </li>
      <li class="nav-item">
        <a class="nav-link" href="products.php"><i class="fa fa-tags"></i> Products</a>
      </li>
    </ul>

    <ul class="navbar-nav ms-auto align-items-center">
      <!-- Session timer -->
      <li class="nav-item me-3">
        <span class="badge bg-success p-2">
          <i class="fa fa-clock"></i> 
          <span id="time-spent">00:00:00</span>
        </span>
      </li>

      <!-- User dropdown -->
      <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
          <i class="fa fa-user-circle"></i> <?= htmlspecialchars($user) ?>
        </a>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><a class="dropdown-item" href="profile.php"><i class="fa fa-id-badge"></i> Profile</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item text-danger" href="logout.php"><i class="fa fa-sign-out-alt"></i> Logout</a></li>
        </ul>
      </li>
    </ul>
  </div>
</nav>

<script>
  const loginTime = <?= $loginTime ?> * 1000; // kutoka PHP, in milliseconds

  function updateTimer(){
    const now = Date.now();
    let diff = Math.floor((now - loginTime) / 1000);

    let hours = Math.floor(diff / 3600);
    let minutes = Math.floor((diff % 3600) / 60);
    let seconds = diff % 60;

    hours = hours.toString().padStart(2,'0');
    minutes = minutes.toString().padStart(2,'0');
    seconds = seconds.toString().padStart(2,'0');

    document.getElementById("time-spent").textContent = `${hours}:${minutes}:${seconds}`;
  }

  setInterval(updateTimer, 1000);
  updateTimer();
</script>
