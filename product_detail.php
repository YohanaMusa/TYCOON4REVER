<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';

// Get product ID
$id = $_GET['id'] ?? null;
if (!$id) {
    die("<div class='container py-5'><div class='alert alert-danger'>Product not found.</div></div>");
}

// Fetch product
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $id]);
$product = $stmt->fetch();

if (!$product) {
    die("<div class='container py-5'><div class='alert alert-danger'>Product not found.</div></div>");
}

// Fetch related products
$relatedStmt = $pdo->prepare("SELECT * FROM products WHERE category = :category AND id != :id LIMIT 12");
$relatedStmt->execute([':category' => $product['category'], ':id' => $product['id']]);
$relatedProducts = $relatedStmt->fetchAll();
?>

<div class="container py-5">
  <div class="row g-5">
    <!-- Product Image -->
    <div class="col-md-6 text-center">
      <div class="product-detail-img shadow-sm rounded-4 p-3">
        <img src="<?= $product['image'] ? '../uploads/'.htmlspecialchars($product['image']) : 'assets/no-image.png' ?>"
             alt="<?= htmlspecialchars($product['name']) ?>"
             class="img-fluid rounded-3 zoom-img">
      </div>
    </div>

    <!-- Product Info -->
    <div class="col-md-6">
      <h1 class="fw-bold text-dark"><?= htmlspecialchars($product['name']) ?></h1>
      <p class="text-muted mb-2"><i class="fa fa-tag me-2"></i><?= htmlspecialchars($product['category'] ?? 'General') ?></p>

      <div class="price-display mb-3">
        <?= isset($product['currency']) ? htmlspecialchars($product['currency']) : 'TZS' ?>
        <span><?= number_format($product['price'], 2) ?></span>
      </div>

      <p class="lead text-muted"><?= nl2br(htmlspecialchars($product['description'])) ?></p>

      <div class="d-flex gap-3 mt-4">
        <form action="cart_action.php" method="post">
          <input type="hidden" name="action" value="add">
          <input type="hidden" name="id" value="<?= htmlspecialchars($product['id']) ?>">
          <input type="hidden" name="qty" value="1">
          <button class="btn btn-lg btn-primary rounded-pill shadow-sm">
            <i class="fa fa-cart-plus me-2"></i> Add to Cart
          </button>
        </form>

        <a href="checkout.php?buy=<?= htmlspecialchars($product['id']) ?>" 
           class="btn btn-lg btn-warning rounded-pill shadow-sm text-white fw-bold">
          <i class="fa fa-bolt me-2"></i> Buy Now
        </a>
      </div>
    </div>
  </div>

  <!-- Related Products Carousel -->
  <?php if ($relatedProducts): ?>
  <div class="related-products mt-5">
    <h3 class="fw-bold mb-4">Related Products</h3>

    <div id="relatedCarousel" class="carousel slide" data-bs-ride="carousel">
      <div class="carousel-inner">

        <?php
        $chunks = array_chunk($relatedProducts, 4); // 4 products per slide
        foreach ($chunks as $index => $chunk): ?>
          <div class="carousel-item <?= $index === 0 ? 'active' : '' ?>">
            <div class="row g-4">
              <?php foreach ($chunk as $rel): ?>
                <div class="col-md-3 col-sm-6">
                  <div class="card h-100 border-0 shadow-sm rounded-4 hover-up">
                    <img src="<?= $rel['image'] ? '../uploads/'.htmlspecialchars($rel['image']) : 'assets/no-image.png' ?>" 
                         class="card-img-top rounded-top-4 small-img" 
                         alt="<?= htmlspecialchars($rel['name']) ?>">

                    <div class="card-body text-center">
                      <h6 class="fw-bold text-dark"><?= htmlspecialchars($rel['name']) ?></h6>
                      <p class="text-muted small mb-2">
                        <?= isset($rel['currency']) ? htmlspecialchars($rel['currency']) : 'TZS' ?>
                        <?= number_format($rel['price'], 2) ?>
                      </p>

                      <div class="d-flex justify-content-center gap-2">
                        <a href="product_detail.php?id=<?= $rel['id'] ?>" 
                           class="btn btn-outline-primary btn-sm rounded-pill">
                           <i class="fa fa-eye me-1"></i> View
                        </a>
                        <form action="cart_action.php" method="post" class="d-inline">
                          <input type="hidden" name="action" value="add">
                          <input type="hidden" name="id" value="<?= htmlspecialchars($rel['id']) ?>">
                          <input type="hidden" name="qty" value="1">
                          <button class="btn btn-outline-success btn-sm rounded-pill">
                            <i class="fa fa-cart-plus me-1"></i> Add
                          </button>
                        </form>
                      </div>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endforeach; ?>

      </div>

      <!-- Controls -->
      <button class="carousel-control-prev" type="button" data-bs-target="#relatedCarousel" data-bs-slide="prev">
        <span class="carousel-control-prev-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
        <span class="visually-hidden">Previous</span>
      </button>
      <button class="carousel-control-next" type="button" data-bs-target="#relatedCarousel" data-bs-slide="next">
        <span class="carousel-control-next-icon bg-dark rounded-circle p-3" aria-hidden="true"></span>
        <span class="visually-hidden">Next</span>
      </button>
    </div>
  </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<style>
  .zoom-img { transition: transform .4s ease; max-height: 450px; }
  .zoom-img:hover { transform: scale(1.05); }
  .price-display { font-size: 1.5rem; font-weight: bold; color: #e67e22; }
  .price-display span { font-size: 2rem; }
  .hover-up { transition: transform .3s ease, box-shadow .3s ease; }
  .hover-up:hover { transform: translateY(-6px); box-shadow: 0 6px 20px rgba(0,0,0,0.1); }
  .small-img { max-height: 180px; object-fit: contain; background: #fff; padding: 10px; }
</style>
