<?php
include "koneksi.php";

$password = md5('123456');
$username = 'admin';

// Check if user exists
$check = $conn->query("SELECT * FROM user WHERE username='$username'");
if ($check->num_rows > 0) {
    // Update password
    $sql = "UPDATE user SET password='$password' WHERE username='$username'";
    if ($conn->query($sql) === TRUE) {
        echo "Password for user '$username' has been successfully RESET to '123456'.<br>";
    } else {
        echo "Error updating password: " . $conn->error;
    }
} else {
    // Create user
    $sql = "INSERT INTO user (username, password, foto) VALUES ('$username', '$password', '')";
    if ($conn->query($sql) === TRUE) {
        echo "User '$username' created with password '123456'.<br>";
    } else {
        echo "Error creating user: " . $conn->error;
    }
}

// Verify
$result = $conn->query("SELECT * FROM user WHERE username='$username'");
$row = $result->fetch_assoc();
echo "Current Database Row for admin: <br>";
echo "Username: " . $row['username'] . "<br>";
echo "Password Hash (MD5): " . $row['password'] . "<br>";
echo "Expected Hash (MD5 of 123456): " . $password . "<br>";

$conn->close();
?>
