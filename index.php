<?php
session_start();
include 'db/config.php';

// Handle Add to Cart HERE (not in cart.php anymore)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'])) {
    $item_id = $_POST['item_id'];
    $quantity = $_POST['quantity'] ?? 1;

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    if (isset($_SESSION['cart'][$item_id])) {
        $_SESSION['cart'][$item_id]['quantity'] += $quantity;
    } else {
        $stmt = $conn->prepare("SELECT name, price FROM menu_items WHERE id = ?");
        $stmt->bind_param("i", $item_id);
        $stmt->execute();
        $stmt->bind_result($name, $price);
        if ($stmt->fetch()) {
            $_SESSION['cart'][$item_id] = [
                'name' => $name,
                'price' => $price,
                'quantity' => $quantity
            ];
        }
        $stmt->close();
    }
    // No redirect, stay on index.php
}

$menu_items = $conn->query("SELECT id, name, price FROM menu_items");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>MalayanHub Menu 🍽️</title>
  <style>
    body {
      background-color: #0e0b1f;
      color: #ffffff;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 40px;
    }
    h2 {
      text-align: center;
      color: #00fff7;
      font-size: 2em;
    }
    .menu-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
      gap: 30px;
      margin-top: 30px;
    }
    .menu-card {
      background-color: #1c1b29;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 0 10px #00fff7;
      text-align: center;
    }
    .menu-card h3 {
      color: #00ffcc;
    }
    .menu-card form {
      margin-top: 15px;
    }
    .menu-card button {
      background-color: #00fff7;
      border: none;
      padding: 10px 15px;
      color: #000;
      font-weight: bold;
      border-radius: 5px;
      cursor: pointer;
    }
    .menu-card button:hover {
      background-color: #00c9aa;
    }
    .nav-cart {
      text-align: center;
      margin-top: 30px;
    }
    .nav-cart a {
      color: #00fff7;
      font-weight: bold;
      text-decoration: none;
    }
    .nav-cart a:hover {
      text-decoration: underline;
    }
  </style>
</head>
<body>
  <h2>🌟 MaLaYaNhUb 🌟</h2>

  <div class="menu-grid">
    <?php while ($item = $menu_items->fetch_assoc()): ?>
      <div class="menu-card">
        <h3><?= htmlspecialchars($item['name']) ?></h3>
        <p>RM <?= number_format($item['price'], 2) ?></p>
        <form action="index.php" method="POST">
          <input type="hidden" name="item_id" value="<?= $item['id'] ?>">
          <input type="number" name="quantity" value="1" min="1" style="width: 60px;">
          <button type="submit">Add to Cart 🛒</button>
        </form>
      </div>
    <?php endwhile; ?>
  </div>

  <div class="nav-cart">
    <p><a href="cart.php">🛒 View Cart</a></p>
  </div>
</body>
</html>
