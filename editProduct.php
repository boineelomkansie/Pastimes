<?php
include("DBConn.php");

$id = $_GET["id"];

$sql = "SELECT * FROM tblClothes
WHERE item_id = $id";

$result = mysqli_query($conn,$sql);

$product = mysqli_fetch_assoc($result);

if(isset($_POST["update"]))
{
    $name = $_POST["name"];
    $brand = $_POST["brand"];
    $price = $_POST["price"];

    $sql = "UPDATE tblClothes
    SET
    item_name='$name',
    brand='$brand',
    price='$price'
    WHERE item_id=$id";

    mysqli_query($conn,$sql);

    header("Location: manageProducts.php");
}
?>

<form method="POST">

    Product Name:
    <input type="text" name="name" value="<?php echo $product['item_name']; ?>">

    Brand:
    <input type="text" name="brand" value="<?php echo $product['brand']; ?>">

    Price:
    <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>">

    <button type="submit" name="update">
        Update Product
    </button>

</form>