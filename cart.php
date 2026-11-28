<?php
session_start();

if (!isset($_SESSION['age_verified'])) {
    header("Location: age_check.php");
    exit();
}

$products = [
    1 => ["name" => "Premium Whisky", "price" => 1500],
    2 => ["name" => "Classic Beer", "price" => 250],
    3 => ["name" => "Premium Vodka", "price" => 1200],
    4 => ["name" => "Red Wine", "price" => 1800],
    5 => ["name" => "Dark Rum", "price" => 1000],
    6 => ["name" => "Premium Scotch", "price" => 2500]
];

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>🛒 Shopping Cart</h1>
    <nav>
        <a href="index.php">Home</a>
    </nav>
</header>

<div class="cart-container">

<h2>Your Selected Products</h2>

<?php if (empty($_SESSION['cart'])): ?>

    <p>Your cart is empty.</p>

<?php else: ?>

<table>
    <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Subtotal</th>
        <th>Action</th>
    </tr>

    <?php foreach ($_SESSION['cart'] as $id => $quantity):

        if (!isset($products[$id])) continue;

        $subtotal = $products[$id]['price'] * $quantity;
        $total += $subtotal;
    ?>

    <tr>
        <td><?php echo htmlspecialchars($products[$id]['name']); ?></td>
        <td>₹<?php echo number_format($products[$id]['price']); ?></td>
        <td><?php echo $quantity; ?></td>
        <td>₹<?php echo number_format($subtotal); ?></td>
        <td>
            <a href="remove.php?id=<?php echo $id; ?>" class="remove">Remove</a>
        </td>
    </tr>

    <?php endforeach; ?>

</table>

<h2 class="total">Total: ₹<?php echo number_format($total); ?></h2>

<?php endif; ?>

<a href="index.php" class="back-btn">Continue Browsing</a>

</div>

</body>
</html>