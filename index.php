<?php require_once "config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FoodBook - Home</title>

  <!-- ✅ CSS COMBINED HERE -->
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
    .nav-links a.active{background:#2563eb;color:#fff;}

    .cart{background:#111827;color:#fff !important;}
    .cart:hover{background:#0b1220 !important;color:#fff !important;}
    .badge{display:inline-block;margin-left:8px;background:#ef4444;color:#fff;font-size:12px;padding:2px 8px;border-radius:999px;}

    .hero{padding:46px 0;}
    .hero-box{background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:22px;box-shadow:0 10px 20px rgba(0,0,0,.04);}
    .hero-box h1{font-size:34px;margin-bottom:8px;}
    .hero-box p{color:#6b7280;line-height:1.6;margin-bottom:14px;}
    .btn{display:inline-block;text-decoration:none;padding:12px 16px;border-radius:10px;font-weight:800;transition:.2s;}
    .btn.primary{background:#2563eb;color:#fff;}
    .btn.primary:hover{background:#1d4ed8;}
    .btn.outline{border:2px solid #2563eb;color:#2563eb;background:transparent;}
    .btn.outline:hover{background:#eef2ff;}

    .row{display:flex;gap:12px;flex-wrap:wrap;margin-top:12px;}
    .pill{background:#f3f4f6;border:1px solid #e5e7eb;padding:10px 12px;border-radius:999px;font-weight:700;}

    @media(max-width:520px){
      .hero-box h1{font-size:28px;}
      .nav-links{gap:8px;}
    }
  </style>
</head>

<body>
  <!-- Navbar -->
  <header class="navbar">
    <div class="container nav-wrap">
      <a class="logo" href="index.php">Food<span>Book</span></a>

      <nav class="nav-links">
        <a class="active" href="index.php">Home</a>

        <?php if(isset($_SESSION["user_id"])): ?>
          <a href="account.php">Account</a>
          <a href="orders.php">Orders</a>
          <a class="cart" href="cart.php">Cart <span class="badge" id="cartCount">0</span></a>
          <a href="logout.php">Logout</a>
        <?php else: ?>
          <a href="login.php">Login</a>
          <a class="cart" href="cart.php">Cart <span class="badge" id="cartCount">0</span></a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <!-- Hero -->
  <section class="hero">
    <div class="container">
      <div class="hero-box">
        <h1>Buy & Sell Food and Books Easily</h1>
        <p>
          One website for both: order tasty food + buy books + sell your own items.
        </p>

        <div class="row">
          <a class="btn primary" href="shop_food.php">Shop Food</a>
          <a class="btn outline" href="shop_books.php">Shop Books</a>
        </div>

        <div class="row">
          <?php if(isset($_SESSION["user_id"])): ?>
            <div class="pill">Logged in as: <?php echo htmlspecialchars($_SESSION["user_name"]); ?></div>
          <?php else: ?>
            <div class="pill">Not logged in</div>
          <?php endif; ?>
          <div class="pill">Cart count uses JS (demo)</div>
        </div>
      </div>
    </div>
  </section>

  <!-- ✅ JS COMBINED HERE -->
  <script>
    // Demo cart count using localStorage
    const cartCount = localStorage.getItem("cartCount") || "0";
    const el = document.getElementById("cartCount");
    if (el) el.textContent = cartCount;
  </script>
</body>
</html>