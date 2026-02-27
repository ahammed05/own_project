<?php require_once "config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Cart - FoodBook</title>
  <style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:Arial,Helvetica,sans-serif;}
    body{background:#f7f8fc;color:#1f2937;}
    .container{width:92%;max-width:1100px;margin:auto;}

    .navbar{background:#fff;border-bottom:1px solid #e5e7eb;position:sticky;top:0;z-index:100;}
    .nav-wrap{display:flex;justify-content:space-between;align-items:center;padding:14px 0;gap:10px;}
    .logo{text-decoration:none;font-size:22px;font-weight:800;color:#111827;}
    .logo span{color:#2563eb;}
    .nav-links{display:flex;gap:14px;align-items:center;flex-wrap:wrap;justify-content:flex-end;}
    .nav-links a{text-decoration:none;color:#374151;font-weight:700;padding:8px 10px;border-radius:8px;transition:.2s;}
    .nav-links a:hover{background:#eef2ff;color:#2563eb;}
    .nav-links a.active{background:#111827;color:#fff;}

    .cart-wrap{padding:40px 0;}
    .card{background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:22px;box-shadow:0 10px 20px rgba(0,0,0,.04);}
    .title{font-size:26px;margin-bottom:8px;}
    .text{color:#6b7280;line-height:1.6;}
    .count{display:inline-block;margin-top:12px;background:#111827;color:#fff;padding:8px 12px;border-radius:999px;font-weight:700;}
  </style>
</head>
<body>
  <header class="navbar">
    <div class="container nav-wrap">
      <a class="logo" href="index.php">Food<span>Book</span></a>
      <nav class="nav-links">
        <a href="index.php">Home</a>
        <a class="active" href="cart.php">Cart</a>
        <?php if(isset($_SESSION["user_id"])): ?>
          <a href="logout.php">Logout</a>
        <?php else: ?>
          <a href="login.php">Login</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <section class="cart-wrap">
    <div class="container">
      <div class="card">
        <h1 class="title">Your Cart</h1>
        <p class="text">This starter page is connected and ready. Add product/cart logic next.</p>
        <div class="count">Items in cart: <span id="cartCount">0</span></div>
      </div>
    </div>
  </section>

  <script>
    const cartCount = localStorage.getItem("cartCount") || "0";
    const el = document.getElementById("cartCount");
    if (el) el.textContent = cartCount;
  </script>
</body>
</html>
