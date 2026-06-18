<?php
include("DBConn.php");

$id = $_GET["id"];

$sql = "SELECT * FROM tblUser WHERE user_id = $id";
$result = mysqli_query($conn, $sql);
$user = mysqli_fetch_assoc($result);

if(isset($_POST["update"]))
{
    $name = $_POST["name"];
    $email = $_POST["email"];

    $sql = "UPDATE tblUser
            SET name='$name',
                email='$email'
            WHERE user_id=$id";

    mysqli_query($conn, $sql);

    header("Location: manageUsers.php");
}
?>

<form method="POST">

    Name:
    <input type="text" name="name" value="<?php echo $user['name']; ?>">

    Email:
    <input type="email" name="email" value="<?php echo $user['email']; ?>">

    <button type="submit" name="update">
        Update User
    </button>

</form>