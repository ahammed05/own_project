<?php
require_once "config.php";

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
  $email = trim($_POST["email"] ?? "");
  $password = trim($_POST["password"] ?? "");

  if ($email === "" || $password === "") {
    $error = "Email and password required!";
  } else {
    $stmt = $conn->prepare("SELECT id, name, email, password FROM users WHERE email=? LIMIT 1");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
      $user = $result->fetch_assoc();

      // Demo user already hashed in DB
      if (password_verify($password, $user["password"])) {
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
        header("Location: index.php");
        exit;
      } else {
        $error = "Wrong password!";
      }
    } else {
      $error = "User not found!";
    }
    $stmt->close();
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - FoodBook</title>

  <style>
    *{margin:0;padding:0;box-sizing:border-box;font-family:Arial,Helvetica,sans-serif;}
    body{background:#f7f8fc;color:#1f2937;}
    .container{width:92%;max-width:1100px;margin:auto;}

    .navbar{background:#fff;border-bottom:1px solid #e5e7eb;padding:14px 0;}
    .logo{text-decoration:none;font-size:22px;font-weight:800;color:#111827;}
    .logo span{color:#2563eb;}

    .wrap{min-height:80vh;display:flex;align-items:center;justify-content:center;padding:30px 0;}
    .card{width:100%;max-width:430px;background:#fff;border:1px solid #e5e7eb;border-radius:16px;padding:22px;box-shadow:0 10px 20px rgba(0,0,0,.04);}
    .card h2{margin-bottom:10px;}
    .field{margin-bottom:12px;}
    .field label{display:block;font-weight:700;margin-bottom:6px;}
    .field input{width:100%;padding:12px;border:1px solid #e5e7eb;border-radius:10px;outline:none;}
    .field input:focus{border-color:#2563eb;}

    .btn{width:100%;border:none;border-radius:10px;padding:12px 16px;font-weight:800;background:#2563eb;color:#fff;cursor:pointer;}
    .btn:hover{background:#1d4ed8;}

    .alert{padding:10px 12px;border-radius:10px;margin-bottom:12px;font-weight:700;}
    .alert.error{background:#fee2e2;color:#991b1b;border:1px solid #fecaca;}

    .small{margin-top:10px;color:#6b7280;font-size:14px;}
    .small code{background:#f3f4f6;padding:2px 6px;border-radius:8px;}
  </style>
</head>

<body>
  <header class="navbar">
    <div class="container">
      <a class="logo" href="index.php">Food<span>Book</span></a>
    </div>
  </header>

  <div class="wrap">
    <div class="card">
      <h2>Login</h2>

      <?php if($error !== ""): ?>
        <div class="alert error"><?php echo htmlspecialchars($error); ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="field">
          <label>Email</label>
          <input type="email" name="email" placeholder="demo@gmail.com" required />
        </div>

        <div class="field">
          <label>Password</label>
          <input type="password" name="password" placeholder="123456" required />
        </div>

        <button class="btn" type="submit">Login</button>
      </form>

      <div class="small">
        Demo: <code>demo@gmail.com</code> / <code>123456</code>
      </div>
    </div>
  </div>
</body>
</html>