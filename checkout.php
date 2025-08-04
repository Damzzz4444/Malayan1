<?php
session_start();
include 'db/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = $_POST['payment_method'] ?? 'Cash';

    if (!isset($_SESSION['cart']) || empty($_SESSION['cart'])) {
        echo "Cart is empty.";
        exit;
    }

    $total_price = 0;
    foreach ($_SESSION['cart'] as $item) {
        $total_price += $item['price'] * $item['quantity'];
    }

    $stmt = $conn->prepare("INSERT INTO orders (total_price, payment_method, created_at) VALUES (?, ?, NOW())");
    $stmt->bind_param("ds", $total_price, $payment_method);
    $stmt->execute();
    $order_id = $stmt->insert_id;
    $stmt->close();

    $item_stmt = $conn->prepare("INSERT INTO order_items (order_id, menu_item_id, quantity) VALUES (?, ?, ?)");
    foreach ($_SESSION['cart'] as $id => $item) {
        $item_stmt->bind_param("iii", $order_id, $id, $item['quantity']);
        $item_stmt->execute();
    }
    $item_stmt->close();

    $_SESSION['cart'] = []; // Kosongkan cart
    header("Location: receipt.php?order_id=" . $order_id);
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Checkout - MalayanHub</title>
    <style>
        body {
            background-color: #0e0b1f;
            color: #ffffff;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            padding: 40px;
        }
        h2 {
            color: #00fff7;
            text-align: center;
        }
        form {
            max-width: 500px;
            margin: auto;
            background-color: #1c1b29;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px #00fff7;
        }
        label, select {
            display: block;
            margin-bottom: 15px;
            font-size: 1.1em;
        }
        select {
            width: 100%;
            padding: 8px;
            border-radius: 5px;
        }
        button {
            background-color: #00fff7;
            border: none;
            color: #000;
            padding: 10px 20px;
            font-weight: bold;
            border-radius: 5px;
            cursor: pointer;
            width: 100%;
        }
        button:hover {
            background-color: #00c9aa;
        }
    </style>
</head>
<body>
    <h2>Checkout</h2>
    <form method="POST">
        <label for="payment_method">Select Payment Method:</label>
        <select name="payment_method" id="payment_method" required>
            <option value="Cash">Cash</option>
            <option value="QR Pay">QR Pay</option>
        </select>
        <button type="submit">Place Order</button>
    </form>
</body>
</html>
