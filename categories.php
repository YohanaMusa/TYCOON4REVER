<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/roles.php';
require_once __DIR__.'/../includes/db.php';
require_once __DIR__.'/../includes/helpers.php';
require_once __DIR__.'/../includes/csrf.php';

require_login();
require_role('admin');

// Fetch categories
$cats = $pdo->query("SELECT * FROM categories ORDER BY created_at DESC")->fetchAll();
?>
<?php include __DIR__.'/../includes/header.php'; ?>

<div class="container mt-5">
  <div class="row justify-content-center">
    <div class="col-md-10">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h3><i class="bi bi-tags"></i> Manage Categories</h3>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
          <i class="bi bi-plus-circle"></i> Add Category
        </button>
      </div>

      <?php if (isset($_GET['success'])): ?>
        <div class="alert alert-success">Category saved successfully!</div>
      <?php endif; ?>
      <?php if (isset($_GET['deleted'])): ?>
        <div class="alert alert-warning">Category deleted successfully!</div>
      <?php endif; ?>

      <div class="card shadow border-0">
        <div class="card-body">
          <table class="table table-hover align-middle">
            <thead class="table-dark">
              <tr>
                <th>#</th>
                <th>Name</th>
                <th>Created At</th>
                <th width="180">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if ($cats): ?>
                <?php foreach ($cats as $i => $c): ?>
                  <tr>
                    <td><?= $i+1 ?></td>
                    <td><?= e($c['name']) ?></td>
                    <td><?= e($c['created_at']) ?></td>
                    <td>
                      <!-- Edit button (future upgrade) -->
                      <button class="btn btn-sm btn-outline-secondary" disabled>
                        <i class="bi bi-pencil"></i> Edit
                      </button>

                      <!-- Delete -->
                      <a href="delete_category.php?id=<?= $c['id'] ?>&csrf=<?= urlencode(csrf_token()) ?>"
                         class="btn btn-sm btn-outline-danger"
                         onclick="return confirm('Are you sure you want to delete this category?');">
                        <i class="bi bi-trash"></i> Delete
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="4" class="text-center text-muted">No categories found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Modal: Add Category -->
<div class="modal fade" id="addCategoryModal" tabindex="-1">
  <div class="modal-dialog">
    <form class="modal-content" method="post" action="save_category.php">
      <?php csrf_input(); ?>
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title"><i class="bi bi-plus-circle"></i> Add Category</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Category Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Save</button>
      </div>
    </form>
  </div>
</div>

<?php include __DIR__.'/../includes/footer.php'; ?>
