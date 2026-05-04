<?php
include("DBConn.php");

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST["name"];
    $email = $_POST["email"];
    $username = $_POST["username"];
    $password = $_POST["password"];
    $confirmPassword = $_POST["confirmPassword"];
    $address = $_POST["address"];

    // Validate password length
    if (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";
    }
    // Check password match
    elseif ($password != $confirmPassword) {
        $message = "Passwords do not match.";
    }
    else {

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Insert into DB (verified = 0)
        $sql = "INSERT INTO tblUser (name, email, username, password, address, verified)
                VALUES ('$name', '$email', '$username', '$hashedPassword', '$address', 0)";

        if (mysqli_query($conn, $sql)) {
            $message = "Registration successful! Wait for admin approval.";
        } else {
            $message = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Register</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <h2>Register</h2>

    <form method="POST">
        Name: <input type="text" name="name" required><br><br>
        Email: <input type="email" name="email" required><br><br>
        Username: <input type="text" name="username" required><br><br>
        Address: <input type="text" name="address" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        Confirm Password: <input type="password" name="confirmPassword" required><br><br>

        <button type="submit">Register</button>
    </form>

    <p style="color:green;"><?php echo $message; ?></p>

    <br>
    <a href="login.php">Go to Login</a>

</body>

</html>