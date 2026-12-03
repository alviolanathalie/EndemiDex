
<?php
$connection = new mysqli(
    "localhost",
    "root",
    "",
    "endemidex_db"
);

if ($connection->connect_error) {
    die("Database connection failed: " . $connection->connect_error);
}

$connection->set_charset("utf8mb4");
?>
