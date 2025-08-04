<?php
session_start();
include 'db/config.php';

// Add to Cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'])) {
    $id = $_POST['item_id'];
    $qty = $_POST['quantity'] ?? 1;

    if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    if (isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id]['quantity'] += $qty;
    } else {
        $stmt = $conn->prepare("SELECT name, price FROM menu_items WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->bind_result($name, $price);
        if ($stmt->fetch()) {
            $_SESSION['cart'][$id] = ['name'=>$name, 'price'=>$price, 'quantity'=>$qty];
        }
        $stmt->close();
    }
    header("Location: cart.php");
    exit();
}

// Remove from Cart
if (isset($_GET['remove'])) {
    unset($_SESSION['cart'][$_GET['remove']]);
    header("Location: cart.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Cart - MalayanHub</title>
    <style>
        body {
            background-color: #0e0b1f; color: #fff; padding: 40px;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        h2 { text-align: center; color: #00fff7; }
        table {
            width: 100%; border-collapse: collapse; margin-top: 30px;
            background-color: #1c1b29; box-shadow: 0 0 10px #00fff7;
        }
        th, td {
            padding: 12px; border: 1px solid #333; text-align: center;
        }
        th { background-color: #24243e; color: #00ffcc; }
        td button {
            padding: 6px 10px; background: #ff004c; color: white;
            border: none; border-radius: 5px; cursor: pointer;
        }
        td button:hover { background-color: #cc003a; }
        .checkout {
            margin-top: 30px; text-align: center;
        }
        .checkout a {
            background-color: #00fff7; color: #000;
            padding: 10px 20px; text-decoration: none;
            font-weight: bold; border-radius: 5px;
        }
        .checkout a:hover { background-color: #00c9aa; }
    </style>
</head>
<body>
    <h2>Your Cart</h2>
    <?php if (!empty($_SESSION['cart'])): ?>
        <table>
            <tr>
                <th>Item</th>
                <th>Price (RM)</th>
                <th>Qty</th>
                <th>Total (RM)</th>
                <th>Action</th>
            </tr>
            <?php $grandTotal = 0; ?>
            <?php foreach ($_SESSION['cart'] as $id => $item): ?>
                <?php $total = $item['price'] * $item['quantity']; ?>
                <tr>
                    <td><?= htmlspecialchars($item['name']) ?></td>
                    <td><?= number_format($item['price'], 2) ?></td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= number_format($total, 2) ?></td>
                    <td><a href="?remove=<?= $id ?>"><button>Remove</button></a></td>
                </tr>
                <?php $grandTotal += $total; ?>
            <?php endforeach; ?>
        </table>
        <div class="checkout">
            <h3>Total: RM <?= number_format($grandTotal, 2) ?></h3>
            <a href="checkout.php">Proceed to Checkout</a>
        </div>
    <?php else: ?>
        <p style="text-align:center; font-size:1.2em;">Your cart is empty.</p>
    <?php endif; ?>
</body>
</html>
