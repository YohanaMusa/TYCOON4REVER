<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/roles.php';
require_once __DIR__.'/../includes/helpers.php';
require_once __DIR__.'/../includes/db.php';
require_once __DIR__.'/../includes/csrf.php';

require_login();
require_role('admin');

/* ---------------------------
   HANDLERS (CREATE/UPDATE/DELETE/DEACTIVATE/UNLOCK)
---------------------------- */

// CREATE
if (isset($_POST['create_user'])) {
    verify_csrf();
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass  = $_POST['password'] ?? '';
    $role  = $_POST['role'] ?? 'customer';

    if ($name && $email && $pass) {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);
        if ($check->fetch()) {
            $_SESSION['flash_success'] = "Email already exists!";
        } else {
            $hash = password_hash($pass, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare("INSERT INTO users (name,email,password,role,status,login_attempts,locked,created_at) VALUES (?,?,?,?, 'active',0,0,NOW())");
            $stmt->execute([$name,$email,$hash,$role]);
            $_SESSION['flash_success'] = "User created successfully!";
        }
    } else {
        $_SESSION['flash_success'] = "Please fill all required fields.";
    }
    header("Location: users.php");
    exit;
}

// UPDATE ROLE
if (isset($_POST['update_role'])) {
    verify_csrf();
    $id   = (int)($_POST['id'] ?? 0);
    $role = $_POST['role'] ?? 'customer';

    if ($id > 0 && in_array($role, ['customer','staff','admin'], true)) {
        $pdo->prepare("UPDATE users SET role=? WHERE id=?")->execute([$role, $id]);
        $_SESSION['flash_success'] = "User role updated successfully!";
    }
    header("Location: users.php");
    exit;
}

// DEACTIVATE USER
if (isset($_POST['deactivate_user'])) {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        $pdo->prepare("UPDATE users SET status='inactive' WHERE id=? AND role!='admin'")->execute([$id]);
        $_SESSION['flash_success'] = "User deactivated successfully!";
    }
    header("Location: users.php");
    exit;
}

// FORCE DELETE (Admin only)
if (isset($_POST['force_delete_user'])) {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        $pdo->prepare("DELETE oi FROM order_items oi JOIN orders o ON oi.order_id = o.id WHERE o.user_id=?")->execute([$id]);
        $pdo->prepare("DELETE FROM orders WHERE user_id=?")->execute([$id]);
        $pdo->prepare("DELETE FROM users WHERE id=? AND role!='admin'")->execute([$id]);
        $_SESSION['flash_success'] = "User and all related data deleted!";
    }
    header("Location: users.php");
    exit;
}

// UNLOCK USER
if (isset($_POST['unlock_user'])) {
    verify_csrf();
    $id = (int)($_POST['id'] ?? 0);
    if ($id > 0) {
        $pdo->prepare("UPDATE users SET locked=0, login_attempts=0 WHERE id=?")->execute([$id]);
        $_SESSION['flash_success'] = "User account unlocked!";
    }
    header("Location: users.php");
    exit;
}

/* ---------------------------
   READ LIST
---------------------------- */
$rows = $pdo->query("SELECT id,name,email,role,status,locked,login_attempts,created_at FROM users ORDER BY id DESC")
            ->fetchAll(PDO::FETCH_ASSOC);

include __DIR__.'/../includes/header.php';
?>

<div class="container mt-5">

  <?php if (!empty($_SESSION['flash_success'])): ?>
    <div class="alert alert-success alert-dismissible fade show" role="alert">
      <i class="fa fa-check-circle"></i> <?= e($_SESSION['flash_success']) ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php unset($_SESSION['flash_success']); ?>
  <?php endif; ?>

  <!-- CREATE USER -->
  <div class="card shadow border-0 mb-4">
    <div class="card-header text-white" style="background: linear-gradient(45deg, #198754, #0d6efd);">
      <h5 class="mb-0"><i class="fa fa-user-plus"></i> Add New User</h5>
    </div>
    <div class="card-body">
      <form method="post" class="row g-3">
        <?php csrf_input(); ?>
        <input type="hidden" name="create_user" value="1">
        <div class="col-md-4">
          <label class="form-label">Name</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Password</label>
          <div class="input-group">
            <input type="password" name="password" id="password" class="form-control" required>
            <button type="button" class="btn btn-outline-primary" id="togglePassword" title="Show/Hide">
              <i class="fa fa-eye" id="toggleIcon"></i>
            </button>
          </div>
        </div>
        <div class="col-md-3">
          <label class="form-label">Role</label>
          <select class="form-select" name="role">
            <option value="customer">Customer</option>
            <option value="staff">Staff</option>
            <option value="admin">Admin</option>
          </select>
        </div>
        <div class="col-12">
          <button class="btn btn-success">
            <i class="fa fa-check-circle"></i> Save User
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- USERS TABLE -->
  <div class="card shadow border-0">
    <div class="card-header text-white d-flex flex-wrap justify-content-between align-items-center" style="background: linear-gradient(45deg, #0d6efd, #6610f2);">
      <h4 class="mb-0"><i class="fa fa-users"></i> Manage Users & Roles</h4>
    </div>

    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
          <thead class="table-light">
            <tr>
              <th>Name</th>
              <th>Email</th>
              <th>Role</th>
              <th>Status</th>
              <th>Locked?</th>
              <th>Created At</th>
              <th class="text-center">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($rows as $r): ?>
              <tr>
                <td><?= e($r['name']) ?></td>
                <td><?= e($r['email']) ?></td>
                <td>
                  <?php if($r['role']==='admin'): ?>
                    <span class="badge bg-danger">Admin</span>
                  <?php elseif($r['role']==='staff'): ?>
                    <span class="badge bg-info text-dark">Staff</span>
                  <?php else: ?>
                    <span class="badge bg-secondary">Customer</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?= $r['status']==='active' 
                        ? '<span class="badge bg-success">Active</span>'
                        : '<span class="badge bg-warning text-dark">Inactive</span>'; ?>
                </td>
                <td>
                  <?= $r['locked'] 
                        ? '<span class="badge bg-danger">Locked</span>'
                        : '<span class="badge bg-success">OK</span>'; ?>
                </td>
                <td><?= date("d M Y", strtotime($r['created_at'])) ?></td>
                <td class="d-flex gap-2 justify-content-center">
                  <!-- UPDATE ROLE -->
                  <form method="post" class="d-flex align-items-center gap-2">
                    <?php csrf_input(); ?>
                    <input type="hidden" name="id" value="<?= e($r['id']) ?>">
                    <input type="hidden" name="update_role" value="1">
                    <select class="form-select form-select-sm w-auto rounded-pill" name="role">
                      <option value="customer" <?= $r['role']==='customer'?'selected':'' ?>>Customer</option>
                      <option value="staff"    <?= $r['role']==='staff'?'selected':'' ?>>Staff</option>
                      <option value="admin"    <?= $r['role']==='admin'?'selected':'' ?>>Admin</option>
                    </select>
                    <button class="btn btn-sm btn-success rounded-pill"><i class="fa fa-check"></i></button>
                  </form>

                  <!-- UNLOCK -->
                  <?php if($r['locked']): ?>
                  <form method="post" onsubmit="return confirm('Unlock this user account?');">
                    <?php csrf_input(); ?>
                    <input type="hidden" name="id" value="<?= e($r['id']) ?>">
                    <input type="hidden" name="unlock_user" value="1">
                    <button class="btn btn-sm btn-primary rounded-pill">
                      <i class="fa fa-unlock"></i>
                    </button>
                  </form>
                  <?php endif; ?>

                  <!-- DEACTIVATE -->
                  <form method="post" onsubmit="return confirm('Deactivate this user?');">
                    <?php csrf_input(); ?>
                    <input type="hidden" name="id" value="<?= e($r['id']) ?>">
                    <input type="hidden" name="deactivate_user" value="1">
                    <button class="btn btn-sm btn-warning rounded-pill" <?= $r['role']==='admin'?'disabled':'' ?>>
                      <i class="fa fa-ban"></i>
                    </button>
                  </form>

                  <!-- FORCE DELETE -->
                  <form method="post" onsubmit="return confirm('⚠ This will delete the user and ALL related data! Continue?');">
                    <?php csrf_input(); ?>
                    <input type="hidden" name="id" value="<?= e($r['id']) ?>">
                    <input type="hidden" name="force_delete_user" value="1">
                    <button class="btn btn-sm btn-danger rounded-pill" <?= $r['role']==='admin'?'disabled':'' ?>>
                      <i class="fa fa-trash"></i>
                    </button>
                  </form>

                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($rows)): ?>
              <tr><td colspan="7" class="text-center text-muted py-4">No users found.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<script>
// Eye toggle password
const btn = document.getElementById('togglePassword');
if (btn) {
  btn.addEventListener('click', () => {
    const input = document.getElementById('password');
    const icon  = document.getElementById('toggleIcon');
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    icon.classList.toggle('fa-eye', !show);
    icon.classList.toggle('fa-eye-slash', show);
  });
}
</script>

<?php include __DIR__.'/../includes/footer.php'; ?>
