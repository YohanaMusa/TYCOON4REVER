<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';

// Cart session
$cart = $_SESSION['cart'] ?? [];
$total = 0;

// Fetch products from DB based on cart
$products = [];
if ($cart) {
    $ids = implode(",", array_map('intval', array_keys($cart)));
    $stmt = $pdo->query("SELECT * FROM products WHERE id IN ($ids)");
    $products = $stmt->fetchAll();
}
?>

<div class="container py-5">
  <h1 class="fw-bold mb-4 text-primary">
    🛒 Your Shopping Cart
  </h1>

  <?php if ($products): ?>
    <div class="table-responsive shadow-sm rounded-4">
      <table class="table align-middle">
        <thead class="table-light">
          <tr>
            <th>Product</th>
            <th>Price</th>
            <th width="120">Qty</th>
            <th>Subtotal</th>
            <th></th>
          </tr>
        </thead>
        <tbody id="cart-body">
          <?php foreach ($products as $p): 
            $qty = isset($cart[$p['id']]) ? (int)$cart[$p['id']] : 1;
            $price = isset($p['price']) ? (float)$p['price'] : 0;
            $subtotal = $price * $qty;
            $total += $subtotal;
          ?>
          <tr id="row-<?= $p['id'] ?>">
            <td>
              <div class="d-flex align-items-center gap-3">
                 <img src="/TYCOON4REVER/uploads/<?= htmlspecialchars($p['image'] ?: 'image.png') ?>"
       alt="<?= htmlspecialchars($p['name']) ?>"
                     class="rounded-3 shadow-sm border" width="70" height="70" style="object-fit:contain;">
                <div>
                  <h6 class="mb-1 fw-bold"><?= htmlspecialchars($p['name']) ?></h6>
                  <small class="text-muted"><?= htmlspecialchars($p['category']) ?></small>
                </div>
              </div>
            </td>
            <td><strong><?= number_format($price,2) ?> TZS</strong></td>
            <td>
              <input type="number" min="1" class="form-control form-control-sm qty-input text-center rounded-pill border-primary" 
                     data-id="<?= $p['id'] ?>" data-price="<?= $price ?>" value="<?= $qty ?>">
            </td>
            <td class="subtotal fw-bold text-success"><?= number_format($subtotal,2) ?> TZS</td>
            <td>
              <button class="btn btn-sm btn-outline-danger rounded-pill remove-item" data-id="<?= $p['id'] ?>">
                <i class="fa fa-trash me-1"></i> Remove
              </button>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <!-- Total -->
    <div class="d-flex justify-content-end mt-4">
      <div class="card shadow-lg rounded-4 p-4 border-0" style="min-width:320px;">
        <h5 class="fw-bold text-dark mb-3">🧾 Cart Summary</h5>
        <div class="d-flex justify-content-between mb-2">
          <span class="fw-semibold">Total:</span>
          <span class="fw-bold text-primary fs-5" id="cart-total"><?= number_format($total,2) ?> TZS</span>
        </div>
        <hr>
        <a href="checkout.php" class="btn btn-success w-100 rounded-pill shadow-sm">
          <i class="fa fa-credit-card me-2"></i> Proceed to Checkout
        </a>
      </div>
    </div>

  <?php else: ?>
    <div class="alert alert-info text-center rounded-4 shadow-sm">
      <i class="fa fa-info-circle me-2"></i> Your cart is empty.  
      <a href="products.php" class="btn btn-primary btn-sm rounded-pill ms-2">
        <i class="fa fa-shopping-bag me-1"></i> Shop Now
      </a>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script>
// Update quantity without reload
document.querySelectorAll('.qty-input').forEach(input => {
  input.addEventListener('change', function() {
    const id = this.dataset.id;
    const qty = this.value;
    const price = parseFloat(this.dataset.price);

    fetch('cart_action.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: new URLSearchParams({action: 'update', id: id, qty: qty})
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        // update subtotal
        const subtotal = (price * qty).toFixed(2) + " TZS";
        this.closest("tr").querySelector(".subtotal").textContent = subtotal;

        // update total
        document.getElementById("cart-total").textContent =
          new Intl.NumberFormat().format(calcTotal()) + " TZS";

        // update badge
        document.getElementById("cart-count").textContent = data.cartCount;
      }
    });
  });
});

// Remove item
document.querySelectorAll('.remove-item').forEach(btn => {
  btn.addEventListener('click', function() {
    const id = this.getAttribute('data-id');

    fetch('cart_action.php', {
      method: 'POST',
      headers: {'Content-Type': 'application/x-www-form-urlencoded'},
      body: new URLSearchParams({action: 'remove', id: id})
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        document.getElementById('row-'+id).remove();
        document.getElementById("cart-total").textContent =
          new Intl.NumberFormat().format(calcTotal()) + " TZS";
        document.getElementById("cart-count").textContent = data.cartCount;
      }
    });
  });
});

// Helper to recalc total client-side
function calcTotal() {
  let total = 0;
  document.querySelectorAll('.qty-input').forEach(input => {
    const qty = parseInt(input.value) || 1;
    const price = parseFloat(input.dataset.price);
    total += qty * price;
  });
  return total.toFixed(2);
}
</script>
