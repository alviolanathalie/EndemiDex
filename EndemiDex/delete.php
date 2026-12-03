<?php
require_once "admin_check.php";
?>

<?php

require_once "database.php";
require_once "admin_check.php";

// Only allow POST requests
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: home.php");
    exit;
}

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    header("Location: homme.php");
    exit;
}

// Delete selected species
$stmt = $connection->prepare(
    "DELETE FROM species WHERE id = ?"
);

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    $stmt->close();

    header("Location: home.php?deleted=1");
    exit;

} else {

    die("Error deleting species: " . htmlspecialchars($stmt->error));

}
?>
