<?php
include '../db/config.php';

// Ambil semua pesanan terbaru
$orders = $conn->query("SELECT * FROM orders ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin - Order List</title>
    <style>
        body {
            font-family: sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        h1 {
            color: #001f60;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            margin-bottom: 40px;
        }
        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: left;
        }
        tr:hover {
            background: #f9f9f9;
        }
        .items {
            font-size: 0.9rem;
            color: #333;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <h1>Admin Panel - Orders</h1>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Payment Method</th>
                <th>Total (RM)</th>
                <th>Items</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($order = $orders->fetch_assoc()): ?>
                <tr>
                    <td><?= $order['id'] ?></td>
                    <td><?= $order['created_at'] ?></td>
                    <td><?= $order['payment_method'] ?></td>
                    <td><?= number_format($order['total_price'], 2) ?></td>
                    <td>
                        <?php
                        $order_id = $order['id'];
                        $sql = "
                            SELECT m.name, oi.quantity 
                            FROM order_items oi 
                            JOIN menu_items m ON oi.menu_item_id = m.id 
                            WHERE oi.order_id = $order_id
                        ";
                        $items = $conn->query($sql);
                        while ($item = $items->fetch_assoc()):
                            echo "<div class='items'>{$item['name']} x {$item['quantity']}</div>";
                        endwhile;
                        ?>
                    </td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
