<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/db.php';
include __DIR__ . '/../includes/header.php';

// Fetch products
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC");
$products = $stmt->fetchAll();
?>

<div class="container py-5">
  <!-- Title -->
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="fw-bold text-primary">📦 Manage Products</h1>
    <a href="add_product.php" class="btn btn-success rounded-pill shadow-sm">
      <i class="fa fa-plus me-2"></i> Add Product
    </a>
  </div>

  <!-- Products Table -->
  <div class="table-responsive shadow-sm rounded-4">
    <table class="table align-middle table-hover mb-0">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>Image</th>
          <th>Name</th>
          <th>Category</th>
          <th>Price</th>
          <th>Stock</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php if ($products): ?>
          <?php foreach ($products as $i => $p): ?>
            <tr>
              <td><?= $i + 1 ?></td>

              <!-- Product Image -->
              <td>
                <div class="product-img-container-admin">
                  <?php if (!empty($p['image'])): ?>
                    <img src="/TYCOON4REVER/uploads/<?= htmlspecialchars($p['image']) ?>" 
                         alt="<?= htmlspecialchars($p['name']) ?>" 
                         class="product-img-admin">
                  <?php else: ?>
                    <img src="/TYCOON4REVER/assets/no-image.png" 
                         alt="No image" 
                         class="product-img-admin">
                  <?php endif; ?>
                </div>
              </td>

              <!-- Product Info -->
              <td class="fw-semibold"><?= htmlspecialchars($p['name']) ?></td>
              <td><?= htmlspecialchars($p['category']) ?></td>
              <td>
                <?= isset($p['currency']) ? htmlspecialchars($p['currency']) : 'TZS' ?>
                <?= number_format($p['price'], 2) ?>
              </td>
              <td><?= htmlspecialchars($p['stock'] ?? 0) ?></td>

              <!-- Actions -->
              <td>
                <a href="edit_product.php?id=<?= $p['id'] ?>" 
                   class="btn btn-sm btn-primary rounded-pill">
                  <i class="fa fa-edit"></i>
                </a>
                <a href="delete_product.php?id=<?= $p['id'] ?>" 
                   class="btn btn-sm btn-danger rounded-pill"
                   onclick="return confirm('Are you sure you want to delete this product?')">
                  <i class="fa fa-trash"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr>
            <td colspan="7" class="text-center text-muted py-4">
              No products found. Add some first.
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__ . '/../includes/footer.php'; ?>

<style>
  .product-img-container-admin {
    width: 70px;
    height: 70px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8f9fa;
    border-radius: 8px;
    overflow: hidden;
  }
  .product-img-admin {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
  }
</style>
