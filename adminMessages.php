<?php
include("DBConn.php");
session_start();

if(!isset($_SESSION["admin"]))
{
    header("Location: adminLogin.php");
    exit();
}

$sql = "SELECT * FROM tblMessage
ORDER BY created_at DESC";

$result = mysqli_query($conn,$sql);
?>

<h2>All Messages</h2>

<table border="1">

    <tr>
        <th>Sender</th>
        <th>Receiver</th>
        <th>Message</th>
        <th>Date</th>
    </tr>

    <?php
while($row = mysqli_fetch_assoc($result))
{
?>

    <tr>

        <td><?php echo $row['sender']; ?></td>
        <td><?php echo $row['receiver']; ?></td>
        <td><?php echo $row['message_content']; ?></td>
        <td><?php echo $row['created_at']; ?></td>

    </tr>

    <?php
}
?>

</table>