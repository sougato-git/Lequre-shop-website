<?php
session_start();

if (!isset($_SESSION['age_verified'])) {
    header("Location: age_check.php");
    exit();
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$products = [
    1 => ["name" => "Premium Whisky", "price" => 1500, "category" => "Whisky", "image" => "https://placehold.co/300x200?text=Whisky"],
    2 => ["name" => "Classic Beer", "price" => 250, "category" => "Beer", "image" => "https://placehold.co/300x200?text=Beer"],
    3 => ["name" => "Premium Vodka", "price" => 1200, "category" => "Vodka", "image" => "https://placehold.co/300x200?text=Vodka"],
    4 => ["name" => "Red Wine", "price" => 1800, "category" => "Wine", "image" => "https://placehold.co/300x200?text=Wine"],
    5 => ["name" => "Dark Rum", "price" => 1000, "category" => "Rum", "image" => "https://placehold.co/300x200?text=Rum"],
    6 => ["name" => "Premium Scotch", "price" => 2500, "category" => "Whisky", "image" => "https://placehold.co/300x200?text=Scotch"]
];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Royal Liquor Store</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>🍷 Royal Liquor Store</h1>

    <nav>
        <a href="index.php">Home</a>
        <a href="cart.php">Cart (<?php echo array_sum($_SESSION['cart']); ?>)</a>
    </nav>
</header>

<section class="hero">
    <h2>Welcome to Royal Liquor Store</h2>
    <p>Explore our product catalogue</p>
</section>

<h2 class="section-title">Our Products</h2>

<div class="products">

<?php foreach ($products as $id => $product): ?>

    <div class="product-card">

        <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="Product">

        <h3><?php echo htmlspecialchars($product['name']); ?></h3>

        <p><?php echo htmlspecialchars($product['category']); ?></p>

        <h3>₹<?php echo number_format($product['price']); ?></h3>

        <form action="add_to_cart.php" method="POST">
            <input type="hidden" name="id" value="<?php echo $id; ?>">
            <button type="submit">Add to Cart</button>
        </form>

    </div>

<?php endforeach; ?>

</div>

<footer>
    <p>Royal Liquor Store | Catalogue Demonstration</p>
    <p>For adults of legal drinking age only.</p>
</footer>

</body>
</html>