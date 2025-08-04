<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['item_id'], $_POST['action'])) {
    $id = $_POST['item_id'];
    $action = $_POST['action'];

    if (isset($_SESSION['cart'][$id])) {
        if ($action == "decrease") {
            $_SESSION['cart'][$id]['quantity']--;
            if ($_SESSION['cart'][$id]['quantity'] <= 0) {
                unset($_SESSION['cart'][$id]);
            }
        } elseif ($action == "remove") {
            unset($_SESSION['cart'][$id]);
        }
    }
}

header("Location: index.php");
exit;
