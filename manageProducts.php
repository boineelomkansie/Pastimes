<?php
include("DBConn.php");
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: adminLogin.php");
    exit();
}

$sql = "SELECT * FROM tblClothes";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Products</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <h2>Manage Products</h2>

    <a href="addProduct.php">Add New Product</a>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Image</th>
            <th>Name</th>
            <th>Brand</th>
            <th>Price</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php
while($row = mysqli_fetch_assoc($result))
{
?>
        <tr>

            <td><?php echo $row['item_id']; ?></td>

            <td>
                <img src="images/<?php echo $row['image']; ?>" width="80">
            </td>

            <td><?php echo $row['item_name']; ?></td>

            <td><?php echo $row['brand']; ?></td>

            <td>R<?php echo $row['price']; ?></td>

            <td><?php echo $row['status']; ?></td>

            <td>

                <a href="editProduct.php?id=<?php echo $row['item_id']; ?>">
                    Edit
                </a>

                |

                <a href="deleteProduct.php?id=<?php echo $row['item_id']; ?>"
                    onclick="return confirm('Delete product?')">
                    Delete
                </a>

            </td>

        </tr>
        <?php
}
?>

    </table>

</body>

</html>