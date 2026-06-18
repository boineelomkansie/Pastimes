<?php
include("DBConn.php");
session_start();

$message = "";

if(isset($_POST["submit"]))
{
    $item_name = $_POST["item_name"];
    $description = $_POST["description"];
    $brand = $_POST["brand"];
    $price = $_POST["price"];

    $image = $_FILES["image"]["name"];

    move_uploaded_file(
        $_FILES["image"]["tmp_name"],
        "images/".$image
    );

    $sql = "INSERT INTO tblClothes
    (item_name, description, price, image, brand, status)
    VALUES
    ('$item_name','$description','$price','$image','$brand','Pending')";

    if(mysqli_query($conn,$sql))
    {
        $message = "Product request submitted successfully.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Sell Clothing</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <h2>Sell Your Clothing</h2>

    <p style="color:green;">
        <?php echo $message; ?>
    </p>

    <form method="POST" enctype="multipart/form-data">

        Product Name:
        <input type="text" name="item_name" required>

        Brand:
        <input type="text" name="brand" required>

        Description:
        <textarea name="description" required></textarea>

        Price:
        <input type="number" step="0.01" name="price" required>

        Image:
        <input type="file" name="image" required>

        <button type="submit" name="submit">
            Submit Request
        </button>

    </form>

</body>

</html>