<?php
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}
?>

<head>
    <link rel="stylesheet" href="css/style.css">
</head>
<h2>Welcome <?php echo $_SESSION["username"]; ?>!</h2>

<p>You are logged in.</p>

<a href="products.php">View Products</a><br>
<a href="sellerUpload.php">Sell Clothing</a><br>
<a href="messages.php">Messages</a><br>
<a href="logout.php">Logout</a>