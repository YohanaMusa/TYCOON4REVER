<!-- Modern Compact Footer -->
<footer class="bg-dark text-light pt-3 pb-2">
  <div class="container text-center text-md-start">
    <div class="row g-3 align-items-center">

      <!-- Brand -->
      <div class="col-md-3">
        <h6 class="fw-bold mb-1">
          <i class="fa-solid fa-gem me-1 text-warning"></i> TYCOON4REVER
        </h6>
        <small class="text-muted">Your trusted online shop</small>
      </div>

      <!-- Links -->
      <div class="col-md-5">
        <ul class="list-inline mb-0 small">
          <li class="list-inline-item"><a href="index.php" class="text-light text-decoration-none">Home</a></li>
          <li class="list-inline-item"><a href="products.php" class="text-light text-decoration-none">Products</a></li>
          <li class="list-inline-item"><a href="cart.php" class="text-light text-decoration-none">Cart</a></li>
          <li class="list-inline-item"><a href="login.php" class="text-light text-decoration-none">Login</a></li>
          <li class="list-inline-item"><a href="register.php" class="text-light text-decoration-none">Register</a></li>
        </ul>
      </div>

      <!-- Social & Contact -->
      <div class="col-md-4 text-md-end">
        <div class="d-flex gap-2 justify-content-center justify-content-md-end mb-1">
          <a href="https://wa.me/255625191177" target="_blank" class="text-success small"><i class="fab fa-whatsapp fa-lg"></i></a>
          <a href="#" class="text-light small"><i class="fab fa-facebook fa-lg"></i></a>
          <a href="#" class="text-light small"><i class="fab fa-twitter fa-lg"></i></a>
          <a href="#" class="text-light small"><i class="fab fa-instagram fa-lg"></i></a>
        </div>
        <small><i class="fa-solid fa-envelope text-warning me-1"></i> yohanamusae5@gmail.com</small><br>
        <small><i class="fa-solid fa-phone text-warning me-1"></i> +255 625 191 177</small>
      </div>

    </div>
  </div>

  <!-- Bottom -->
  <div class="bg-black text-center mt-2 py-1">
    <small>© <?= date("Y") ?> <strong>TYCOON4REVER</strong> — All rights reserved.</small>
  </div>
</footer>

<!-- Floating WhatsApp -->
<a href="https://wa.me/255625191177" target="_blank" 
   class="whatsapp-float d-flex align-items-center justify-content-center">
   <i class="fab fa-whatsapp"></i>
</a>

<style>
  footer a.text-light:hover {
    color: #ffc107 !important;
    transition: .3s;
  }
  .whatsapp-float {
    position: fixed;
    bottom: 15px;
    right: 15px;
    background: #25d366;
    color: #fff;
    border-radius: 50%;
    width: 42px;
    height: 42px;
    font-size: 20px;
    text-align: center;
    box-shadow: 0 3px 8px rgba(0,0,0,0.25);
    z-index: 1000;
    transition: .3s;
  }
  .whatsapp-float:hover {
    background: #1ebe5d;
    transform: scale(1.05);
  }
</style>
