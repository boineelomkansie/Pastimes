<?php
include("DBConn.php");
session_start();

require_once("classes/ShoppingCart.php");

$cart = new ShoppingCart();

// Add item to cart
if (isset($_POST["addToCart"])) {

    $cart->AddItem(
        $_POST["id"],
        $_POST["name"],
        $_POST["price"],
        1
    );

    echo "<script>alert('Item added to cart!');</script>";
}

// Protect page
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

// Get products
$sql = "SELECT * FROM tblClothes";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Products</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <h2>Available Clothing Items</h2>

    <p style="text-align:center;">
        <a href="cart.php">🛒 View Cart</a>
    </p>

    <table border="1">
        <tr>
            <th>Image</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Action</th>
        </tr>

        <?php
        while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>

            <td>
                <img src="images/<?php echo $row['image']; ?>" width="100">
            </td>

            <td>
                <?php echo $row['item_name']; ?>
            </td>

            <td>
                <?php echo $row['description']; ?>
            </td>

            <td>
                R<?php echo $row['price']; ?>
            </td>

            <td>

                <form method="POST">

                    <input type="hidden" name="id" value="<?php echo $row['item_id']; ?>">

                    <input type="hidden" name="name" value="<?php echo $row['item_name']; ?>">

                    <input type="hidden" name="price" value="<?php echo $row['price']; ?>">

                    <button type="submit" name="addToCart">
                        Add To Cart
                    </button>

                </form>

            </td>

        </tr>

        <?php
        }
        ?>

    </table>

    <br>

    <a href="logout.php">Logout</a>

</body>

</html>