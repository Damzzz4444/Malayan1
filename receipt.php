<?php
date_default_timezone_set('Asia/Kuala_Lumpur');

include 'db/config.php';

if (!isset($_GET['order_id'])) {
    echo "Order ID is missing.";
    exit;
}

$order_id = $_GET['order_id'];

$stmt = $conn->prepare("SELECT created_at, payment_method, total_price FROM orders WHERE id = ?");
$stmt->bind_param("i", $order_id);
$stmt->execute();
$stmt->bind_result($created_at, $payment_method, $total_price);
if (!$stmt->fetch()) {
    echo "Order not found.";
    exit;
}
$stmt->close();

$item_stmt = $conn->prepare("
    SELECT mi.name, mi.price, oi.quantity
    FROM order_items oi
    JOIN menu_items mi ON oi.menu_item_id = mi.id
    WHERE oi.order_id = ?
");
$item_stmt->bind_param("i", $order_id);
$item_stmt->execute();
$item_stmt->bind_result($item_name, $price, $quantity);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Receipt - MalayanHub</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
        }
        h2 {
            color: #0d3c84;
        }
        .line {
            border-top: 1px solid #ccc;
            margin: 20px 0;
        }
        .total {
            font-weight: bold;
            font-size: 1.1em;
        }
    </style>
</head>
<body>
    <h2>Receipt</h2>
    <p><strong>Order ID:</strong> <?= htmlspecialchars($order_id) ?></p>
    <p><strong>Date:</strong> <?= date('Y-m-d H:i:s', strtotime($created_at)) ?></p>
    <p><strong>Payment Method:</strong> <?= htmlspecialchars($payment_method) ?></p>

    <div class="line"></div>

    <p><strong>Items:</strong></p>
    <ul>
    <?php while ($item_stmt->fetch()): ?>
        <li><?= htmlspecialchars($item_name) ?> x <?= $quantity ?> = RM <?= number_format($price * $quantity, 2) ?></li>
    <?php endwhile; ?>
    </ul>

    <p class="total">Total Paid: RM <?= number_format($total_price, 2) ?></p>
</body>
</html>
