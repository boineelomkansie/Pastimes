<?php
include("DBConn.php");

// Disable foreign key checks
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 0");

// Drop table
$sql = "DROP TABLE IF EXISTS tblUser";
mysqli_query($conn, $sql);

// Enable foreign key checks again
mysqli_query($conn, "SET FOREIGN_KEY_CHECKS = 1");

// Recreate table
$sql = "CREATE TABLE tblUser (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100),
    email VARCHAR(100),
    username VARCHAR(50),
    password VARCHAR(255),
    address VARCHAR(255),
    verified INT DEFAULT 0
)";
mysqli_query($conn, $sql);

// Load data
$file = fopen("userData.txt", "r");

if ($file) {
    while (($line = fgets($file)) !== false) {
        $data = explode(",", trim($line));

        $name = $data[0];
        $email = $data[1];
        $username = $data[2];
        $password = password_hash($data[3], PASSWORD_DEFAULT);
        $address = $data[4];
        $verified = $data[5];

        $sql = "INSERT INTO tblUser (name, email, username, password, address, verified)
                VALUES ('$name', '$email', '$username', '$password', '$address', '$verified')";

        mysqli_query($conn, $sql);
    }

    fclose($file);
    echo "Table created and data loaded successfully!";
} else {
    echo "Error opening file.";
}
?>