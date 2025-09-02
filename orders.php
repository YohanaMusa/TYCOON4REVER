<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/roles.php';
require_once __DIR__.'/../includes/helpers.php';
require_once __DIR__.'/../includes/db.php';
require_once __DIR__.'/../includes/csrf.php';

require_login(); 
require_role('admin');

if(is_post()){
  verify_csrf();
  $id=(int)($_POST['id']??0);

  if(isset($_POST['payment_status'])){
    $ps=$_POST['payment_status'];
    if(in_array($ps,['pending','paid','failed'])){
      $pdo->prepare('UPDATE orders SET payment_status=? WHERE id=?')->execute([$ps,$id]);
    }
  }

  if(isset($_POST['order_status'])){
    $os=$_POST['order_status'];
    if(in_array($os,['new','processing','ready','completed','cancelled'])){
      $pdo->prepare('UPDATE orders SET order_status=? WHERE id=?')->execute([$os,$id]);
      if($os==='ready'){
        $msg='Your order #'.$id.' is ready for pickup at: '.$_POST['pickup_location'];
        $pdo->prepare('UPDATE orders SET pickup_location=? WHERE id=?')->execute([$_POST['pickup_location'],$id]);
        $pdo->prepare('INSERT INTO messages (order_id,message) VALUES (?,?)')->execute([$id,$msg]);
      }
    }
  }

  header('Location: orders.php'); 
  exit;
}

$rows=$pdo->query('SELECT * FROM orders ORDER BY id DESC')->fetchAll();
include __DIR__.'/../includes/header.php';
?>

<div class="container mt-5">
  <h2 class="mb-4 text-primary">Manage Orders</h2>

  <div class="table-responsive">
    <table class="table table-hover align-middle shadow-sm rounded">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>User</th>
          <th>Total</th>
          <th>Payment</th>
          <th>Status</th>
          <th>Pickup</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach($rows as $r): ?>
        <tr>
          <td><span class="fw-bold">#<?= e($r['id']) ?></span></td>
          <td><?= e($r['user_id']) ?></td>
          <td>$<?= money($r['total']) ?></td>
          <td>
            <span class="badge bg-info"><?= e($r['payment_method']) ?></span>
            <small>(<?= e($r['payment_status']) ?>)</small>
          </td>
          <td>
            <span class="badge 
              <?php 
                switch($r['order_status']){
                  case 'new': echo 'bg-secondary'; break;
                  case 'processing': echo 'bg-warning'; break;
                  case 'ready': echo 'bg-info'; break;
                  case 'completed': echo 'bg-success'; break;
                  case 'cancelled': echo 'bg-danger'; break;
                }
              ?>">
              <?= e($r['order_status']) ?>
            </span>
          </td>
          <td><?= e($r['pickup_location']) ?></td>
          <td>
            <!-- Update form -->
            <form method="post" class="d-flex flex-wrap gap-2">
              <?php csrf_input(); ?>
              <input type="hidden" name="id" value="<?= e($r['id']) ?>">

              <select class="form-select form-select-sm" name="payment_status">
                <option <?= $r['payment_status']==='pending'?'selected':'' ?>>pending</option>
                <option <?= $r['payment_status']==='paid'?'selected':'' ?>>paid</option>
                <option <?= $r['payment_status']==='failed'?'selected':'' ?>>failed</option>
              </select>

              <select class="form-select form-select-sm" name="order_status">
                <option <?= $r['order_status']==='new'?'selected':'' ?>>new</option>
                <option <?= $r['order_status']==='processing'?'selected':'' ?>>processing</option>
                <option <?= $r['order_status']==='ready'?'selected':'' ?>>ready</option>
                <option <?= $r['order_status']==='completed'?'selected':'' ?>>completed</option>
                <option <?= $r['order_status']==='cancelled'?'selected':'' ?>>cancelled</option>
              </select>

              <input class="form-control form-control-sm" name="pickup_location" 
                     placeholder="Pickup Location" 
                     value="<?= e($r['pickup_location']) ?>">

              <button class="btn btn-primary btn-sm">Update</button>
              <a class="btn btn-outline-secondary btn-sm" href="../public/invoice.php?id=<?= e($r['id']) ?>">Invoice</a>
            </form>

            <!-- Delete form -->
            <form method="post" action="delete_order.php" onsubmit="return confirm('Are you sure you want to delete this order?')" class="mt-2">
              <?php csrf_input(); ?>
              <input type="hidden" name="id" value="<?= e($r['id']) ?>">
              <button class="btn btn-danger btn-sm w-100">Delete</button>
            </form>
          </td>
        </tr>

        <!-- Remarks Section -->
        <tr>
          <td colspan="7" class="bg-light">
            <div class="p-3 rounded border">
              <h6 class="fw-bold text-secondary">Remarks</h6>
              <ul class="list-group mb-2">
                <?php
                $remarks = $pdo->prepare("SELECT id, remark, created_at 
                                          FROM order_remarks 
                                          WHERE order_id=? ORDER BY created_at DESC");
                $remarks->execute([$r['id']]);
                foreach($remarks as $rm): ?>
                  <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span><?= e($rm['remark']) ?> 
                      <small class="text-muted">(<?= e($rm['created_at']) ?>)</small>
                    </span>
                    <form method="post" action="delete_remark.php" 
                          onsubmit="return confirm('Delete this remark?')">
                      <?php csrf_input(); ?>
                      <input type="hidden" name="id" value="<?= e($rm['id']) ?>">
                      <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                  </li>
                <?php endforeach; ?>
              </ul>
            </div>
          </td>
        </tr>

      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<?php include __DIR__.'/../includes/footer.php'; ?>
