<?php
require_once __DIR__."/../includes/db.php";
require_once __DIR__."/../includes/helpers.php";
require_once __DIR__."/../includes/csrf.php";

$msg = '';
if (is_post()) {
    verify_csrf();
    $email = trim($_POST['email'] ?? '');
    $code  = trim($_POST['code'] ?? '');
    $p1    = $_POST['password'] ?? '';
    $p2    = $_POST['password2'] ?? '';

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $msg = "Invalid email format.";
    } else {
        $st = $pdo->prepare("SELECT * FROM password_resets WHERE email=? AND code=? AND expires_at > NOW()");
        $st->execute([$email, $code]);
        $row = $st->fetch();

        if (!$row) {
            $msg = "Invalid or expired code.";
        } elseif ($p1 !== $p2) {
            $msg = "Passwords do not match.";
        } else {
            $hash = password_hash($p1, PASSWORD_DEFAULT);
            $pdo->prepare("UPDATE users SET password=? WHERE email=?")->execute([$hash, $email]);
            $pdo->prepare("DELETE FROM password_resets WHERE email=?")->execute([$email]);
            $msg = "Password successfully reset. <a href='login.php'>Login</a>";
        }
    }
}
include __DIR__."/../includes/header.php";
?>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
  .auth-card {
    max-width: 400px;
    margin: 40px auto;
    padding: 30px;
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 6px 18px rgba(0, 0, 0, 0.1);
  }
  .auth-card h2 {
    text-align: center;
    color: #2563eb;
    margin-bottom: 20px;
  }
  .input {
    width: 100%;
    padding: 12px 40px;
    margin: 10px 0;
    border: 1px solid #d1d5db;
    border-radius: 10px;
    outline: none;
  }
  .btn {
    width: 100%;
    padding: 12px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-weight: bold;
  }
  .btn:hover {
    background: #1d4ed8;
  }
  .alert {
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 8px;
    font-size: 14px;
  }
  .alert.good {
    background: #dcfce7;
    color: #166534;
  }
  .alert.bad {
    background: #fee2e2;
    color: #b91c1c;
  }
</style>

<div class="auth-card">
  <h2><i class="fa fa-unlock-alt"></i> Reset Password</h2>

  <?php if ($msg): ?>
    <div class="alert <?= strpos($msg, 'successfully') !== false ? 'good' : 'bad' ?>">
      <?= $msg ?>
    </div>
  <?php endif; ?>

  <form method="post">
    <?php csrf_input(); ?>
    
    <label>Email</label>
    <input class="input" type="email" name="email" placeholder="you@example.com" required>

    <label>Reset Code</label>
    <input class="input" type="text" name="code" placeholder="123456" required>

    <label>New Password</label>
    <input class="input" type="password" name="password" required>

    <label>Confirm Password</label>
    <input class="input" type="password" name="password2" required>

    <button class="btn" style="margin-top:16px"><i class="fa fa-save"></i> Reset Password</button>
  </form>
</div>

<!-- Bootstrap JS (Optional) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<?php include __DIR__."/../includes/footer.php"; ?>
