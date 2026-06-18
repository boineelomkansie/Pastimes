<?php
include("DBConn.php");

$id = $_GET["id"];

$sql = "DELETE FROM tblClothes
WHERE item_id = $id";

mysqli_query($conn,$sql);

header("Location: manageProducts.php");
?>