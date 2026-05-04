<?php
include("DBConn.php");

$id = $_GET["id"];

// Update user
$sql = "UPDATE tblUser SET verified=1 WHERE user_id=$id";
mysqli_query($conn, $sql);

header("Location: adminDashboard.php");
?>