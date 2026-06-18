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

<!DOCTYPE html>
<html>

<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <h2>Admin Dashboard</h2>

    <div style="text-align:center; margin-bottom:20px;">

        <a href="manageProducts.php">Manage Products</a> |
        <a href="manageUsers.php">Manage Users</a> |
        <a href="adminMessages.php">View Messages</a> |
        <a href="logout.php">Logout</a>

    </div>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Username</th>
            <th>Status</th>
            <th>Action</th>
        </tr>

        <?php
    while ($row = mysqli_fetch_assoc($result))
    {
        echo "<tr>";

        echo "<td>".$row["user_id"]."</td>";
        echo "<td>".$row["name"]."</td>";
        echo "<td>".$row["username"]."</td>";

        echo "<td>".
             ($row["verified"] ? "Approved" : "Pending")
             ."</td>";

        if ($row["verified"] == 0)
        {
            echo "<td>
                    <a href='verifyUser.php?id=".$row["user_id"]."'>
                        Approve
                    </a>
                  </td>";
        }
        else
        {
            echo "<td>---</td>";
        }

        echo "</tr>";
    }
    ?>

    </table>

</body>

</html>