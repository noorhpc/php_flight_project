<?php
include 'dbconnect.php';

// Admin account details
$name = "Admin User";
$email = "admin@gmail.com";
$password = password_hash("admin123", PASSWORD_DEFAULT); // default password
$role = "admin";

// Check if admin already exists
$check = $connection->query("SELECT * FROM users WHERE email='$email'");

if ($check->num_rows > 0) {
    echo "✅ Admin already exists!<br>";
} else {
    // Insert admin
    $sql = "INSERT INTO users (name, email, password, role) 
            VALUES ('$name', '$email', '$password', '$role')";

    if ($connection->query($sql)) {
        echo "Admin account created successfully!<br>";
        echo " Email: admin@gmail.com<br>";
        echo " Password: admin123";
    } else {
        echo "Error: " . $connection->error;
    }
}
?>
