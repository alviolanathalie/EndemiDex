<?php
require_once "database.php";

$username = "admin";
$password = password_hash("Admin123", PASSWORD_DEFAULT);

$stmt = $connection->prepare(
    "UPDATE admin SET password = ? WHERE username = ?"
);

$stmt->bind_param("ss", $password, $username);

if ($stmt->execute()) {
    echo "Password updated successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$connection->close();
?>