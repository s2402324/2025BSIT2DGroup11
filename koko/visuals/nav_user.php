<?php
if (!isset($_SESSION)) {
    session_start();
}
?>
<header class="site-header">
  <div class="tape-top"></div>

  <div class="nav-bar">
    <div class="nav-left">
      <a class="nav-link" href="shop.php">SHOP+</a>
      <a class="nav-link" href="about.php">ABOUT+</a>
    </div>

    <div class="nav-logo">
      <a href="index_user.php"><img src="WEB_KOKOBAP/pics/LOGO.png" alt="Logo"></a>
    </div>

    <div class="nav-right">
      <span class="nav-link">WELCOME <?php echo strtoupper(htmlspecialchars($_SESSION['customer_username'] ?? 'GUEST')); ?></span>
      <a class="nav-link" href="customer_logout.php">LOGOUT</a>
      <a class="cart-link" href="cart.php"><img src="WEB_KOKOBAP/pics/CART DESIGN.png" alt="Cart"></a>
    </div>
  </div>
</header>
