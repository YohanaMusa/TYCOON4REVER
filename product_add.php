<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/roles.php';
require_once __DIR__.'/../includes/db.php';
require_once __DIR__.'/../includes/csrf.php';

require_login();
require_role('admin');

// Fetch categories
$cats = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $name = trim($_POST['name']);
    $desc = trim($_POST['description']);
    $price = (float)$_POST['price'];
    $cat   = (int)$_POST['category_id'];

    // Handle file upload
    $imgPath = null;
    if (!empty($_FILES['image']['name'])) {
        $targetDir = __DIR__."/../uploads/";
        if(!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $filename = time() . "_" . basename($_FILES["image"]["name"]);
        $targetFile = $targetDir . $filename;

        if (move_uploaded_file($_FILES["image"]["tmp_name"], $targetFile)) {
            $imgPath = "uploads/" . $filename;
        }
    }

    // Insert product
    $stmt = $pdo->prepare("INSERT INTO products (category_id, name, description, price, image) 
                           VALUES (?,?,?,?,?)");
    $stmt->execute([$cat, $name, $desc, $price, $imgPath]);

    header("Location: products.php");
    exit;
}

include __DIR__."/../includes/header.php";
?>

<div class="container mt-5">
  <div class="card shadow-lg border-0">
    <div class="card-header bg-primary text-white">
      <h4 class="mb-0">➕ Add New Product</h4>
    </div>
    <div class="card-body">
      <form method="post" enctype="multipart/form-data" class="needs-validation" novalidate>
        <?php csrf_input(); ?>
        
        <div class="mb-3">
          <label class="form-label fw-semibold">Product Name</label>
          <input type="text" name="name" class="form-control" required>
          <div class="invalid-feedback">Please enter a product name.</div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Description</label>
          <textarea name="description" class="form-control" rows="3"></textarea>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Price</label>
          <input type="number" step="0.01" name="price" class="form-control" required>
          <div class="invalid-feedback">Please provide a valid price.</div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Category</label>
          <select name="category_id" class="form-select" required>
            <option value="">-- Select Category --</option>
            <?php foreach($cats as $c): ?>
              <option value="<?= e($c['id']) ?>"><?= e($c['name']) ?></option>
            <?php endforeach; ?>
          </select>
          <div class="invalid-feedback">Please choose a category.</div>
        </div>

        <div class="mb-3">
          <label class="form-label fw-semibold">Image</label>
          <input type="file" name="image" class="form-control">
          <div class="form-text">Upload product image (JPG, PNG, GIF).</div>
        </div>

        <div class="d-flex justify-content-between">
          <a href="products.php" class="btn btn-secondary">
            <i class="bi bi-arrow-left"></i> Back
          </a>
          <button type="submit" class="btn btn-success">
            <i class="bi bi-save"></i> Save Product
          </button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
// Bootstrap client-side validation
(() => {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')
  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }
      form.classList.add('was-validated')
    }, false)
  })
})()
</script>

<?php include __DIR__."/../includes/footer.php"; ?>
