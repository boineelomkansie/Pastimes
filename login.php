<?php
include("DBConn.php");
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST["username"];
    $password = $_POST["password"];

    // Get user from DB
    $sql = "SELECT * FROM tblUser WHERE username='$username'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        // Check password
        if (password_verify($password, $row["password"])) {

            // Check if user is verified
            if ($row["verified"] == 1) {

                $_SESSION["username"] = $username;
                header("Location: userPage.php");

            } else {
                $error = "Account not verified by admin.";
            }

        } else {
            $error = "Incorrect password.";
        }

    } else {
        $error = "User not found.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Login</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <h2>Login</h2>

    <form method="POST">
        Username: <input type="text" name="username" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <button type="submit">Login</button>
    </form>

    <p style="color:red;"><?php echo $error; ?></p>

</body>

</html>