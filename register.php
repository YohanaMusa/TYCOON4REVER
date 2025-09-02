<?php
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/helpers.php';
require_once __DIR__.'/../includes/db.php';
require_once __DIR__.'/../includes/csrf.php';

$error = '';

if (is_post()) {
    // ✅ Verify CSRF token properly
    if (!isset($_POST['csrf_token']) || !verify_csrf($_POST['csrf_token'])) {
        $error = "Invalid CSRF token. Please try again.";
    } else {
        $name  = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $pass  = $_POST['password'] ?? '';
        $pass2 = $_POST['password2'] ?? '';

        if (!$name || !$email || !$pass || !$pass2) {
            $error = 'All fields are required.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Invalid email address.';
        } elseif ($pass !== $pass2) {
            $error = 'Passwords do not match.';
        } elseif (strlen($pass) < 8 || !preg_match('/[A-Z]/', $pass) || !preg_match('/\d/', $pass)) {
            $error = 'Password must be at least 8 characters, include a capital letter and a number.';
        } else {
            try {
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $st = $pdo->prepare('INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)');
                $st->execute([$name, $email, $hash, 'customer']);

                // Redirect to login with success flag
                header("Location: login.php?registered=1");
                exit;
            } catch (Exception $e) {
                $error = 'Email already taken.';
            }
        }
    }
}

include __DIR__.'/../includes/header.php';
?>

<style>
  .auth-card {
    max-width: 420px;
    margin: 40px auto;
    padding: 30px;
    border-radius: 15px;
    background: #fff;
    box-shadow: 0 6px 18px rgba(0,0,0,0.1);
  }
  .auth-card h2 {
    text-align: center;
    color: #2563eb;
    margin-bottom: 20px;
  }
  .input {
    width: 100%;
    padding: 12px 40px 12px 40px;
    margin: 10px 0;
    border: 1px solid #d1d5db;
    border-radius: 10px;
    outline: none;
    transition: all 0.2s;
  }
  .input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,0.2);
  }
  .label {
    display: block;
    margin-top: 10px;
    font-weight: 600;
    color: #374151;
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
    transition: background 0.2s;
  }
  .btn:hover {
    background: #1d4ed8;
  }
  .alert.bad {
    background: #fee2e2;
    color: #b91c1c;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 14px;
  }
  .field-icon {
    position: absolute;
    top: 50%;
    left: 12px;
    transform: translateY(-50%);
    color: #2563eb;
  }
  .toggle-eye {
    position: absolute;
    top: 50%;
    right: 12px;
    transform: translateY(-50%);
    cursor: pointer;
    color: #2563eb;
  }
  .mini {
    text-align: center;
    margin-top: 15px;
    font-size: 14px;
  }
  .mini .link {
    color: #2563eb;
    font-weight: 600;
    text-decoration: none;
  }
</style>

<div class="card auth-card">
  <h2><i class="fa fa-user-plus"></i> Create Account</h2>

  <?php if($error): ?>
    <div class="alert bad"><i class="fa fa-times-circle"></i> <?= e($error) ?></div>
  <?php endif; ?>

  <form method="post" onsubmit="return requireFields(this,['name','email','password','password2']);">
    <?php csrf_input(); ?>

    <label class="label">Full name</label>
    <div style="position:relative">
      <i class="fa fa-user field-icon"></i>
      <input class="input" type="text" id="name" name="name" placeholder="Your name">
    </div>

    <label class="label">Email</label>
    <div style="position:relative">
      <i class="fa fa-envelope field-icon"></i>
      <input class="input" type="email" id="email" name="email" placeholder="you@example.com">
    </div>

    <label class="label">Password</label>
    <div style="position:relative">
      <i class="fa fa-lock field-icon"></i>
      <input class="input" type="password" id="password" name="password" placeholder="Strong password">
      <i class="fa fa-eye toggle-eye" onclick="togglePasswords(this)"></i>
    </div>

    <label class="label">Confirm password</label>
    <div style="position:relative">
      <i class="fa fa-lock field-icon"></i>
      <input class="input" type="password" id="password2" name="password2" placeholder="Repeat password">
    </div>

    <button class="btn" style="margin-top:16px"><i class="fa fa-user-plus"></i> Register</button>
  </form>

  <p class="mini">Already have an account? <a class="link" href="login.php">Login</a></p>
</div>

<script>
  function togglePasswords(el){
    const pass1 = document.getElementById('password');
    const pass2 = document.getElementById('password2');
    const isHidden = pass1.type === "password";

    pass1.type = isHidden ? "text" : "password";
    pass2.type = isHidden ? "text" : "password";

    if(isHidden){
      el.classList.remove("fa-eye");
      el.classList.add("fa-eye-slash");
    } else {
      el.classList.remove("fa-eye-slash");
      el.classList.add("fa-eye");
    }
  }
</script>

<?php include __DIR__.'/../includes/footer.php'; ?>
