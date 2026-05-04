<?php
include("DBConn.php");
session_start();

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

    <script>
    function addToCart(price) {
        alert("Item added! Price: R" + price);
    }
    </script>
    <link rel="stylesheet" href="css/style.css">

</head>

<body>

    <h2>Available Clothing Items</h2>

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
    echo "<tr>";

    echo "<td><img src='images/".$row["image"]."' width='100'></td>";
    echo "<td>".$row["item_name"]."</td>";
    echo "<td>".$row["description"]."</td>";
    echo "<td>R".$row["price"]."</td>";

    echo "<td>
        <button onclick='addToCart(".$row["price"].")'>
            Add to Cart
        </button>
    </td>";

    echo "</tr>";
}
?>

    </table>

    <br>
    <a href="logout.php">Logout</a>

</body>

</html>