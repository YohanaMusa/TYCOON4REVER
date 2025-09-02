<?php include __DIR__.'/../includes/header.php'; ?>
<!-- Font Awesome kwa icons -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
  .reset-card {
    max-width: 400px;
    margin: 50px auto;
    padding: 30px;
    border-radius: 16px;
    background: #fff;
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    font-family: "Segoe UI", sans-serif;
    text-align: center;
  }
  .reset-icon {
    font-size: 50px;
    color: #2563eb;
    margin-bottom: 10px;
  }
  .reset-card h2 {
    margin-bottom: 25px;
    color: #2563eb;
    font-size: 22px;
  }
  .step {
    display: none;
    text-align: left;
  }
  .step.active {
    display: block;
    animation: fade .4s;
  }
  @keyframes fade {
    from {opacity:0; transform: translateY(10px);}
    to {opacity:1; transform: translateY(0);}
  }
  .input {
    width: 100%;
    padding: 12px 14px;
    margin: 10px 0 18px;
    border: 1px solid #ddd;
    border-radius: 10px;
    outline: none;
    font-size: 15px;
    transition: all .2s;
  }
  .input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,.15);
  }
  .btn {
    width: 100%;
    padding: 12px;
    background: #2563eb;
    border: none;
    color: #fff;
    border-radius: 10px;
    font-weight: 600;
    cursor: pointer;
    transition: background .2s;
  }
  .btn:hover { background: #1d4ed8; }
  .alert {
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 15px;
    font-size: 14px;
  }
  .alert.bad { background:#fee2e2; color:#b91c1c; }
  .alert.ok  { background:#dcfce7; color:#166534; }
  .mini {
    text-align:center;
    margin-top:20px;
    font-size:14px;
  }
</style>

<div class="reset-card">
  <div class="reset-icon"><i class="fa-solid fa-lock"></i></div>
  <h2>Forgot Password</h2>
  <div id="msg"></div>

  <!-- Step 1 -->
  <div class="step active" id="step1">
    <label>Email</label>
    <input type="email" id="email" class="input" placeholder="Enter your email">
    <button class="btn" onclick="sendCode()">Send Code</button>
  </div>

  <!-- Step 2 -->
  <div class="step" id="step2">
    <label>Verification Code</label>
    <input type="text" id="code" class="input" placeholder="Enter 6-digit code">
    <button class="btn" onclick="verifyCode()">Verify Code</button>
  </div>

  <!-- Step 3 -->
  <div class="step" id="step3">
    <label>New Password</label>
    <input type="password" id="password" class="input" placeholder="Enter new password">
    <label>Confirm Password</label>
    <input type="password" id="password2" class="input" placeholder="Confirm new password">
    <button class="btn" onclick="resetPassword()">Reset Password</button>
  </div>

  <p class="mini"><a href="login.php">Back to Login</a></p>
</div>

<script>
function showMsg(type,text){
  document.getElementById('msg').innerHTML =
    '<div class="alert '+(type?'ok':'bad')+'">'+text+'</div>';
}
function showStep(n){
  document.querySelectorAll('.step').forEach(s=>s.classList.remove('active'));
  document.getElementById('step'+n).classList.add('active');
}

function sendCode(){
  let email=document.getElementById('email').value;
  fetch('reset_api.php',{method:'POST',body:new URLSearchParams({action:'send_code',email})})
  .then(r=>r.json()).then(d=>{
    showMsg(d.ok,d.msg);
    if(d.ok) showStep(2);
  });
}
function verifyCode(){
  let email=document.getElementById('email').value;
  let code=document.getElementById('code').value;
  fetch('reset_api.php',{method:'POST',body:new URLSearchParams({action:'verify_code',email,code})})
  .then(r=>r.json()).then(d=>{
    showMsg(d.ok,d.msg);
    if(d.ok) showStep(3);
  });
}
function resetPassword(){
  let email=document.getElementById('email').value;
  let code=document.getElementById('code').value;
  let password=document.getElementById('password').value;
  let password2=document.getElementById('password2').value;
  fetch('reset_api.php',{method:'POST',body:new URLSearchParams({action:'reset_password',email,code,password,password2})})
  .then(r=>r.json()).then(d=>{
    showMsg(d.ok,d.msg);
    if(d.ok) setTimeout(()=>location.href='login.php',2000);
  });
}
</script>
<?php include __DIR__.'/../includes/footer.php'; ?>
