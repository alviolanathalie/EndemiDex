<?php
require_once "admin_check.php";
?>


<?php
require_once "admin_check.php";
require_once "database.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: home.php");
    exit;
}

$scientific_name = trim($_POST['scientific_name'] ?? '');
$common_name = trim($_POST['common_name'] ?? '');
$description = trim($_POST['description'] ?? '');
$habitat = trim($_POST['habitat'] ?? '');
$is_endemic = $_POST['is_endemic'] ?? 'Yes';
$family_id = (int) ($_POST['family_id'] ?? 0);
$status_id = (int) ($_POST['status_id'] ?? 0);
$image_url = trim($_POST['image_url'] ?? '');

if (
    $scientific_name === '' ||
    $common_name === '' ||
    $family_id <= 0 ||
    $status_id <= 0 ||
    !in_array($is_endemic, ['Yes', 'No'], true)
) {
    die("Please complete all required fields.");
}

$stmt = $connection->prepare(
    "INSERT INTO species
    (scientific_name, common_name, description, habitat,
     is_endemic, family_id, status_id, image_url)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
);

$stmt->bind_param(
    "sssssiss",
    $scientific_name,
    $common_name,
    $description,
    $habitat,
    $is_endemic,
    $family_id,
    $status_id,
    $image_url
);

if ($stmt->execute()) {
    $stmt->close();
    header("Location: home.php");
    exit;
} else {
    echo "Error adding species: " . htmlspecialchars($stmt->error);
}

$stmt->close();
?>
