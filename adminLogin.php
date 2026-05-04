<?php
include("DBConn.php");
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST["email"];
    $password = $_POST["password"];

    $sql = "SELECT * FROM tblAdmin WHERE email='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {

        $row = mysqli_fetch_assoc($result);

        // ⚠️ For now plain text (we upgrade later)
        if ($password == $row["password"]) {

            $_SESSION["admin"] = $email;
            header("Location: adminDashboard.php");

        } else {
            $error = "Incorrect password.";
        }

    } else {
        $error = "Admin not found.";
    }
}
?>

<head>
    <link rel="stylesheet" href="css/style.css">
</head>
<h2>Admin Login</h2>

<form method="POST">
    Email: <input type="text" name="email"><br><br>
    Password: <input type="password" name="password"><br><br>
    <button type="submit">Login</button>
</form>

<p style="color:red;"><?php echo $error; ?></p>