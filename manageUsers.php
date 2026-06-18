<?php
include("DBConn.php");
session_start();

if (!isset($_SESSION["admin"])) {
    header("Location: adminLogin.php");
    exit();
}

$sql = "SELECT * FROM tblUser";
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Manage Users</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <h2>Manage Users</h2>

    <table border="1">

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Username</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>

        <?php
while($row = mysqli_fetch_assoc($result))
{
?>

        <tr>

            <td><?php echo $row['user_id']; ?></td>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['email']; ?></td>
            <td><?php echo $row['username']; ?></td>
            <td><?php echo $row['verified'] ? 'Approved' : 'Pending'; ?></td>

            <td>

                <a href="editUser.php?id=<?php echo $row['user_id']; ?>">
                    Edit
                </a>

                |

                <a href="deleteUser.php?id=<?php echo $row['user_id']; ?>" onclick="return confirm('Delete user?')">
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