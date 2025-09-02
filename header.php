<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Cart count
$cartCount = 0;
if (!empty($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $c) {
        $cartCount += $c['qty'] ?? 1;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>TYCOON4REVER</title>

  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <!-- Animate.css -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" rel="stylesheet">

  <style>
    body { 
      padding-top: 80px; 
      background: #f5f7fa; 
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }
    .navbar {
      background: linear-gradient(90deg, #004aad, #6f42c1);
      box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    .navbar-brand {
      font-weight: 800;
      font-size: 1.6rem;
      color: #fff !important;
      letter-spacing: 1px;
    }
    .nav-link {
      font-weight: 500;
      color: #f0f0f0 !important;
      margin: 0 6px;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      gap: 6px;
    }
    .nav-link i {
      font-size: 1rem;
      padding: 6px;
      border-radius: 50%;
      background: rgba(255,255,255,0.1);
      transition: 0.3s;
    }
    .nav-link:hover i {
      background: rgba(255,255,255,0.3);
      transform: scale(1.1);
    }
    .nav-link:hover {
      color: #fff !important;
      transform: translateY(-2px);
    }
    .cart-icon {
      position: relative;
      font-size: 1.6rem;
      color: #fff;
      margin-right: 20px;
      transition: 0.3s;
    }
    .cart-icon:hover {
      color: #ffdd57;
      transform: scale(1.1);
    }
    .cart-badge {
      position: absolute;
      top: -8px;
      right: -14px;
      font-size: 0.75rem;
      padding: 4px 7px;
      border-radius: 50px;
      background: #ff4d6d;
      color: #fff;
      font-weight: bold;
    }
    .btn-modern {
      border-radius: 25px;
      padding: 6px 16px;
      font-weight: 500;
      transition: 0.3s;
    }
    .btn-modern:hover {
      transform: scale(1.05);
    }
    .dropdown-menu {
      border-radius: 12px;
    }
    .dropdown-item i {
      margin-right: 8px;
      color: #6f42c1;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
  <div class="container">
    <!-- Brand -->
    <a class="navbar-brand" href="/TYCOON4REVER/public/index.php">
      <i class="fa-solid fa-store text-warning"></i> TYCOON4REVER
    </a>

    <!-- Back & Previous Buttons -->
    <div class="d-flex align-items-center ms-3">
      <button class="btn btn-outline-light btn-modern me-2" onclick="history.back()">
        <i class="fa-solid fa-arrow-left"></i> Back
      </button>
      <button class="btn btn-outline-info btn-modern me-3" onclick="history.go(-1)">
        <i class="fa-solid fa-rotate-left"></i> Previous
      </button>
    </div>

    <!-- Mobile toggle -->
    <button class="navbar-toggler text-white" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Menu -->
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link active" href="/TYCOON4REVER/public/index.php">
            <i class="fa fa-house text-info"></i> Home
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/TYCOON4REVER/public/products.php">
            <i class="fa fa-boxes text-success"></i> Products
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="/TYCOON4REVER/public/orders.php">
            <i class="fa fa-clipboard-list text-warning"></i> Orders
          </a>
        </li>
      </ul>

      <!-- Cart -->
      <a href="/TYCOON4REVER/public/cart.php" class="cart-icon">
        <i class="fa-solid fa-cart-shopping"></i>
        <span id="cart-count" class="cart-badge <?= $cartCount>0?'':'d-none' ?>">
          <?= $cartCount ?>
        </span>
      </a>

      <!-- Auth -->
      <?php if (!empty($_SESSION['user'])): ?>
        <div class="dropdown">
          <button class="btn btn-light btn-modern dropdown-toggle" data-bs-toggle="dropdown">
            <i class="fa fa-user text-primary"></i> <?= htmlspecialchars($_SESSION['user']['name']) ?>
          </button>
          <ul class="dropdown-menu dropdown-menu-end shadow">
            
            <?php if ($_SESSION['user']['role'] === 'customer'): ?>
              <li>
                <a class="dropdown-item" href="/TYCOON4REVER/public/orders.php">
                  <i class="fa fa-box"></i> My Orders
                </a>
              </li>
            <?php endif; ?>

            <?php if ($_SESSION['user']['role'] === 'admin'): ?>
              <li>
                <a class="dropdown-item" href="/TYCOON4REVER/admin/dashboard.php">
                  <i class="fa fa-gauge"></i> Admin Dashboard
                </a>
              </li>
            <?php endif; ?>

            <?php if ($_SESSION['user']['role'] === 'staff'): ?>
              <li>
                <a class="dropdown-item" href="/TYCOON4REVER/staff/dashboard.php">
                  <i class="fa fa-clipboard-list"></i> Manage Orders
                </a>
              </li>
            <?php endif; ?>

            <li>
              <a class="dropdown-item" href="/TYCOON4REVER/public/logout.php">
                <i class="fa fa-right-from-bracket"></i> Logout
              </a>
            </li>
          </ul>
        </div>
      <?php else: ?>
        <a href="/TYCOON4REVER/public/login.php" class="btn btn-outline-light btn-modern me-2">Login</a>
        <a href="/TYCOON4REVER/public/register.php" class="btn btn-warning btn-modern">Register</a>
      <?php endif; ?>
    </div>
  </div>
</nav>

<div class="container py-4">

<!-- JS -->
<script>
function updateCartCount(count) {
  const badge = document.getElementById("cart-count");
  if (badge) {
    badge.textContent = count;
    if (count > 0) badge.classList.remove("d-none");
    else badge.classList.add("d-none");

    badge.classList.add("animate__animated","animate__bounceIn");
    setTimeout(()=>badge.classList.remove("animate__animated","animate__bounceIn"),600);
  }
}
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
