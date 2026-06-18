<?php
include("DBConn.php");
session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

$message = "";

if(isset($_POST["send"]))
{
    $sender = $_SESSION["username"];
    $receiver = $_POST["receiver"];
    $content = $_POST["message"];

    $sql = "INSERT INTO tblMessage
    (sender, receiver, message_content)
    VALUES
    ('$sender','$receiver','$content')";

    mysqli_query($conn,$sql);

    $message = "Message sent successfully.";
}

$username = $_SESSION["username"];

$sql = "SELECT * FROM tblMessage
WHERE sender='$username'
OR receiver='$username'
ORDER BY created_at DESC";

$result = mysqli_query($conn,$sql);
?>

<!DOCTYPE html>
<html>

<head>
    <title>Messages</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <h2>Messages</h2>

    <p style="color:green;">
        <?php echo $message; ?>
    </p>

    <form method="POST">

        Receiver Username:
        <input type="text" name="receiver" required>

        Message:
        <textarea name="message" required></textarea>

        <button type="submit" name="send">
            Send Message
        </button>

    </form>

    <hr>

    <h3>Conversation History</h3>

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

            <td><?php echo $row["sender"]; ?></td>

            <td><?php echo $row["receiver"]; ?></td>

            <td><?php echo $row["message_content"]; ?></td>

            <td><?php echo $row["created_at"]; ?></td>

        </tr>

        <?php
}
?>

    </table>

</body>

</html>