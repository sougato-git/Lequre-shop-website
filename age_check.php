<?php
session_start();

if (isset($_POST['confirm'])) {
    $_SESSION['age_verified'] = true;
    header("Location: index.php");
    exit();
}

if (isset($_POST['deny'])) {
    session_destroy();
    echo "Sorry, access is restricted.";
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Age Verification</title>
    <link rel="stylesheet" href="style.css">
</head>
<body class="age-page">

<div class="age-box">
    <h1>🍷 Liquor Store</h1>
    <h2>Age Verification</h2>
    <p>You must be of legal drinking age in your location to enter.</p>

    <form method="POST">
        <button type="submit" name="confirm">I am of legal age</button>
        <button type="submit" name="deny" class="deny">I am underage</button>
    </form>
</div>

</body>
</html>