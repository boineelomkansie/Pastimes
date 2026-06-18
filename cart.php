<?php
session_start();

require_once("classes/ShoppingCart.php");

$cart = new ShoppingCart();

// Remove item
if (isset($_GET["remove"])) {
    $cart->RemoveItem($_GET["remove"]);
}

// Empty cart
if (isset($_GET["empty"])) {
    $cart->EmptyCart();
}

// Update quantities
if (isset($_POST["updateCart"]))
{
    foreach ($_POST["quantity"] as $productId => $qty)
    {
        $cart->UpdateQuantity($productId, $qty);
    }
}

// Checkout
$message = "";

if (isset($_POST["checkout"])) {

    if ($cart->Checkout()) {
        $message = "Checkout completed successfully!";
        $cart->EmptyCart();
    } else {
        $message = "Your cart is empty.";
    }
}

$items = $cart->GetItems();
$total = $cart->GetTotal();
?>

<!DOCTYPE html>
<html>

<head>
    <title>Shopping Cart</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <h2>Shopping Cart</h2>

    <p style="color:green;">
        <?php echo $message; ?>
    </p>

    <form method="POST">
        <table border="1">

            <tr>
                <th>Product</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>

            <?php

    if (!empty($items))
    {
        foreach ($items as $item)
        {
            $subtotal = $item["price"] * $item["quantity"];
            ?>

            <tr>

                <td><?php echo $item["name"]; ?></td>

                <td>R<?php echo $item["price"]; ?></td>

                <td>
                    <input type="number" name="quantity[<?php echo $item['id']; ?>]"
                        value="<?php echo $item['quantity']; ?>" min="1" style="width:60px;">
                </td>

                <td>R<?php echo $subtotal; ?></td>

                <td>
                    <a href="cart.php?remove=<?php echo $item['id']; ?>">
                        Remove
                    </a>
                </td>

            </tr>

            <?php
        }
    }
    else
    {
        echo "<tr><td colspan='5'>Cart is empty</td></tr>";
    }

    ?>

        </table>
        <br>

        <button type="submit" name="updateCart">
            Update Cart
        </button>

    </form>

    <h3>Total: R<?php echo number_format($total, 2); ?></h3>

    <form method="POST">

        <button type="submit" name="checkout">
            Checkout
        </button>

    </form>

    <br>

    <a href="cart.php?empty=1">
        Empty Cart
    </a>

    <br><br>

    <a href="products.php">
        Continue Shopping
    </a>

</body>

</html>