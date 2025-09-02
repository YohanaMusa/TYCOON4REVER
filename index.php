<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';

// Fetch products (latest 6 only)
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 6");
$products = $stmt->fetchAll();
?>

<div class="container py-5">

  <!-- Welcome Section -->
  <div class="row mb-5">
    <div class="col text-center">
      <h1 class="display-4 fw-bold text-primary">Welcome to Our Modern Store!</h1>
      <p class="lead text-muted">
        Discover the best quality and latest products at affordable prices. Shop with us today and enjoy a modern shopping experience!
      </p>
      <a href="#products-section" class="btn btn-lg btn-primary rounded-pill shadow-sm">
        <i class="fa fa-shopping-cart me-2"></i> Shop Now
      </a>
    </div>
  </div>

  <hr class="my-5">

  <!-- Products Section -->
  <h2 id="products-section" class="fw-bold mb-4 text-center text-primary">🛒 Latest Products</h2>

  <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
    <?php if ($products): ?>
      <?php foreach($products as $p): ?>
        <div class="col">
          <div class="card h-100 shadow-lg border-0 rounded-4 overflow-hidden transition-transform">
            
            <!-- Product Image -->
            <img src="<?= $p['image'] ? '../uploads/'.htmlspecialchars($p['image']) : 'assets/no-image.png' ?>"
                 class="card-img-top"
                 alt="<?= htmlspecialchars($p['name']) ?>"
                 style="height:220px; object-fit:cover;">

            <div class="card-body d-flex flex-column">
              <h5 class="card-title fw-bold text-dark"><?= htmlspecialchars($p['name']) ?></h5>
              <p class="card-text text-muted small mb-2">
                <?= mb_strimwidth(htmlspecialchars($p['description']), 0, 80, '…') ?>
              </p>

              <div class="mb-3">
                <span class="badge bg-success fs-6">
                  <?= isset($p['currency']) ? htmlspecialchars($p['currency']) : 'TZS' ?>
                  <?= number_format($p['price'], 2) ?>
                </span>
              </div>
               
              <div class="mt-auto">
                <!-- Add to Cart -->
                <form class="add-to-cart-form d-grid gap-2">
                  <input type="hidden" name="action" value="add">
                  <input type="hidden" name="id" value="<?= htmlspecialchars($p['id']) ?>">
                  <input type="hidden" name="qty" value="1">
                  <button type="submit" class="btn btn-primary rounded-pill shadow-sm">
                    <i class="fa fa-cart-plus me-2"></i> Add to Cart
                  </button>
                </form>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="col-12 text-center">
        <div class="alert alert-info rounded-4 shadow-sm">
          No products added yet.
        </div>
      </div>
    <?php endif; ?>
  </div>

  <!-- See More Button -->
  <div class="row mt-5">
    <div class="col text-center">
      <a href="products.php" class="btn btn-outline-primary btn-lg rounded-pill shadow-sm px-4">
        See More Products <i class="fa fa-arrow-right ms-2"></i>
      </a>
    </div>
  </div>

</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<script>
// Handle Add to Cart AJAX
document.querySelectorAll(".add-to-cart-form").forEach(form => {
  form.addEventListener("submit", function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    fetch("cart_action.php", {
      method: "POST",
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.success) {
        // Update cart count badge instantly
        document.getElementById("cart-count").innerText = data.cartCount;
      }
    })
    .catch(err => console.error("Error:", err));
  });
});
</script>

<style>
  .display-4 {
    font-size: 3rem;
    font-weight: 700;
    color: #0d6efd;
  }

  .lead {
    font-size: 1.25rem;
    color: #6c757d;
  }

  /* Card hover effect */
  .card:hover {
    box-shadow: 0 15px 30px rgba(0,0,0,0.2);
    transform: translateY(-8px);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  /* Image hover */
  .card-img-top {
    transition: transform 0.3s ease-in-out;
  }

  .card:hover .card-img-top {
    transform: scale(1.1);
  }

  /* Button primary */
  .btn-primary {
    font-weight: 600;
    padding: 12px 18px;
    background-color: #0d6efd;
    border-radius: 50px;
    transition: background-color 0.3s ease, transform 0.2s ease;
  }

  .btn-primary:hover {
    background-color: #0056b3;
    transform: scale(1.05);
  }

  /* See more button */
  .btn-outline-primary {
    border-width: 2px;
    font-weight: 600;
    transition: all 0.3s ease;
  }

  .btn-outline-primary:hover {
    background-color: #0d6efd;
    color: #fff;
    transform: translateY(-3px);
  }
</style>
