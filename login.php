<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/helpers.php';
require_once __DIR__.'/../includes/csrf.php';
require_once __DIR__.'/../includes/db.php'; // hakikisha DB ipo

$error = '';

if (is_post()) {
    if (!isset($_POST['csrf_token']) || !verify_csrf($_POST['csrf_token'])) {
        $error = 'CSRF Token si sahihi, jaribu tena.';
    } else {
        $email    = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);

        if (!$email || !$password) {
            $error = 'Weka Email na Password zote.';
        } else {
            // check kama user yupo
            $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch();

            if ($user) {
                // cheki kama imefungwa
                if ($user['locked']) {
                    $error = 'Account yako imefungwa. Wasiliana na staff.';
                } else {
                    // verify password
                    if (password_verify($password, $user['password'])) {
                        // reset attempts
                        $pdo->prepare("UPDATE users SET login_attempts = 0 WHERE id = ?")
                            ->execute([$user['id']]);

                        // login success
                        login($email, $password, $remember);
                        session_regenerate_id(true);

                        $role = $user['role'];
                        if ($role === 'admin') {
                            header("Location: ".BASE_URL."/admin/dashboard.php");
                        } elseif ($role === 'staff') {
                            header("Location: ".BASE_URL."/staff/dashboard.php");
                        } else {
                            header("Location: ".BASE_URL."/public/");
                        }
                        exit;
                    } else {
                        // wrong password
                        $attempts = $user['login_attempts'] + 1;
                        if ($attempts >= 3) {
                            $pdo->prepare("UPDATE users SET login_attempts=?, locked=1 WHERE id=?")
                                ->execute([$attempts, $user['id']]);
                            $error = "Umefanya majaribio 3 yasiyofanikiwa. Account yako imefungwa.";
                        } else {
                            $pdo->prepare("UPDATE users SET login_attempts=? WHERE id=?")
                                ->execute([$attempts, $user['id']]);
                            $error = "Password sio sahihi. Jaribu tena (Majaribio $attempts/3)";
                        }
                    }
                }
            } else {
                $error = "Email haipo.";
            }
        }
    }
}

include __DIR__.'/../includes/header.php';
?>

<!-- Modern Login CSS -->
<style>
  body {
    background: #f3f4f6;
    font-family: 'Segoe UI', sans-serif;
  }
  .auth-card {
    max-width: 420px;
    margin: 60px auto;
    padding: 35px;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 8px 25px rgba(0,0,0,0.1);
  }
  .auth-card h2 {
    text-align: center;
    color: #2563eb;
    margin-bottom: 25px;
    font-weight: 700;
  }
  .input {
    width: 100%;
    padding: 12px 45px 12px 40px;
    margin: 12px 0;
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
    padding: 13px;
    background: #2563eb;
    color: white;
    border: none;
    border-radius: 10px;
    cursor: pointer;
    font-weight: bold;
    transition: background 0.2s;
    font-size: 16px;
  }
  .btn:hover {
    background: #1d4ed8;
  }
  .alert.bad {
    background: #fee2e2;
    color: #b91c1c;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 14px;
  }
  .field-icon {
    position: absolute;
    top: 50%;
    left: 14px;
    transform: translateY(-50%);
    color: #2563eb;
    font-size: 16px;
  }
  .toggle-eye {
    position: absolute;
    top: 50%;
    right: 14px;
    transform: translateY(-50%);
    cursor: pointer;
    color: #2563eb;
    font-size: 16px;
  }
  .options {
    display: flex;
    justify-content: space-between;
    font-size: 14px;
    margin-top: 8px;
  }
  .options a {
    color: #2563eb;
    text-decoration: none;
  }
  .options a:hover {
    text-decoration: underline;
  }
  .mini {
    text-align: center;
    margin-top: 15px;
    font-size: 14px;
  }
</style>

<div class="card auth-card">
  <h2><i class="fa fa-sign-in-alt"></i> Login</h2>
  <?php if ($error): ?>
    <div class="alert bad"><i class="fa fa-times-circle"></i> <?= e($error) ?></div>
  <?php endif; ?>

  <form method="post" onsubmit="return requireFields(this, ['email', 'password']);">
    <?php csrf_input(); ?>

    <label class="label">Email</label>
    <div style="position:relative">
      <i class="fa fa-envelope field-icon"></i>
      <input class="input" type="email" id="email" name="email" placeholder="you@example.com" required>
    </div>

    <label class="label">Password</label>
    <div style="position:relative">
      <i class="fa fa-lock field-icon"></i>
      <input class="input" type="password" id="password" name="password" placeholder="Your password" required>
      <i class="fa fa-eye toggle-eye" onclick="togglePassword('password', this)"></i>
    </div>

    <div class="options">
      <label><input type="checkbox" name="remember"> Remember me</label>
      <a href="forgot_password.php">Forgot password?</a>
    </div>

    <button class="btn" style="margin-top:18px"><i class="fa fa-arrow-right"></i> Login</button>
  </form>

  <p class="mini">No account? <a class="link" href="register.php">Create one</a></p>
</div>

<script>
  function togglePassword(id, el) {
    const input = document.getElementById(id);
    if (input.type === "password") {
      input.type = "text";
      el.classList.remove("fa-eye");
      el.classList.add("fa-eye-slash");
    } else {
      input.type = "password";
      el.classList.remove("fa-eye-slash");
      el.classList.add("fa-eye");
    }
  }
  function requireFields(form, fields) {
    for (let field of fields) {
        let element = form.querySelector(`[name=${field}]`);
        if (!element.value.trim()) {
            alert(`${field.charAt(0).toUpperCase() + field.slice(1)} is required.`);
            element.focus();
            return false;
        }
    }
    return true;
  }
</script>

<?php include __DIR__.'/../includes/footer.php'; ?>
