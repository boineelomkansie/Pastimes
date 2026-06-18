<?php
include("DBConn.php");

if(isset($_POST["save"]))
{
    $name = $_POST["name"];
    $brand = $_POST["brand"];
    $price = $_POST["price"];
    $description = $_POST["description"];

    $image = $_FILES["image"]["name"];

    move_uploaded_file(
        $_FILES["image"]["tmp_name"],
        "images/".$image
    );

    $sql = "INSERT INTO tblClothes
    (item_name,description,price,image,brand,status)
    VALUES
    ('$name','$description','$price','$image','$brand','Approved')";

    mysqli_query($conn,$sql);

    header("Location: manageProducts.php");
}
?>

<form method="POST" enctype="multipart/form-data">

    Product Name:
    <input type="text" name="name" required>

    Brand:
    <input type="text" name="brand" required>

    Description:
    <textarea name="description"></textarea>

    Price:
    <input type="number" step="0.01" name="price">

    Image:
    <input type="file" name="image">

    <button type="submit" name="save">
        Save Product
    </button>

</form>