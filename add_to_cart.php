<?php
session_start();

if (!isset($_SESSION['age_verified'])) {
    header("Location: age_check.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $id = (int) $_POST['id'];

    if ($id >= 1 && $id <= 6) {

        if (!isset($_SESSION['cart'][$id])) {
            $_SESSION['cart'][$id] = 0;
        }

        $_SESSION['cart'][$id]++;
    }
}

header("Location: cart.php");
exit();
?>