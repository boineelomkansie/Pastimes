<?php
include("DBConn.php");

$id = $_GET["id"];

$sql = "DELETE FROM tblUser
        WHERE user_id = $id";

mysqli_query($conn, $sql);

header("Location: manageUsers.php");
?>