<?php
include("DBConn.php");
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: adminLogin.php");
    exit();
}

// Get all users
$sql = "SELECT * FROM tblUser";
$result = mysqli_query($conn, $sql);
?>

<head>
    <link rel="stylesheet" href="css/style.css">
</head>
<h2>Admin Dashboard</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Username</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    <?php
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>".$row["user_id"]."</td>";
    echo "<td>".$row["name"]."</td>";
    echo "<td>".$row["username"]."</td>";
    echo "<td>".($row["verified"] ? "Approved" : "Pending")."</td>";

    if ($row["verified"] == 0) {
        echo "<td><a href='verifyUser.php?id=".$row["user_id"]."'>Approve</a></td>";
    } else {
        echo "<td>---</td>";
    }

    echo "</tr>";
}
?>

</table>