<?php
require_once "admin_check.php";
?>

<?php

require_once "database.php";
require_once "admin_check.php";

$error = "";

// Get selected bird ID
$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);

if ($id <= 0) {
    header("Location: home.php");
    exit;
}

// Get families
$families = $connection->query(
    "SELECT id, family_name FROM family ORDER BY family_name ASC"
);

// Get conservation statuses
$statuses = $connection->query(
    "SELECT id, status_name FROM conservation_status ORDER BY status_name ASC"
);

// Update bird information
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $common_name = trim($_POST['common_name'] ?? '');
    $scientific_name = trim($_POST['scientific_name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $family_id = (int)($_POST['family_id'] ?? 0);
    $status_id = (int)($_POST['status_id'] ?? 0);
    $image_url = trim($_POST['image_url'] ?? '');

    if (
        $common_name === '' ||
        $scientific_name === '' ||
        $family_id <= 0 ||
        $status_id <= 0
    ) {

        $error = "Please fill in all required fields.";

    } else {

        $stmt = $connection->prepare(
            "UPDATE species
             SET common_name = ?,
                 scientific_name = ?,
                 description = ?,
                 family_id = ?,
                 status_id = ?,
                 image_url = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "sssiisi",
            $common_name,
            $scientific_name,
            $description,
            $family_id,
            $status_id,
            $image_url,
            $id
        );

        if ($stmt->execute()) {

            $stmt->close();

            header("Location: home.php?updated=1");
            exit;

        } else {

            $error = "Unable to update species: " . $stmt->error;

        }

    }

}

// Get existing bird information
$stmt = $connection->prepare(
    "SELECT * FROM species WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$bird = $stmt->get_result()->fetch_assoc();

$stmt->close();

if (!$bird) {
    die("Bird species not found.");
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Bird | EndemiDex</title>

    <link rel="stylesheet" href="style.css">

</head>

<body>

<nav class="navbar">

    <div class="logo">
        <span class="logo-icon">🐦</span>
        <span>Endemi<span class="highlight">Dex</span></span>
    </div>

    <ul class="nav-links">
        <li><a href="home.php">Home</a></li>
        <li><a href="about.php">About</a></li>
    </ul>

</nav>


<div class="edit-container">

    <h1>Edit Bird Species</h1>

    <?php if ($error !== ''): ?>

        <p class="form-error">
            <?= htmlspecialchars($error) ?>
        </p>

    <?php endif; ?>


    <form method="POST" action="edit.php">

        <input type="hidden" name="id" value="<?= $id ?>">


        <label>Common Name</label>

        <input
            type="text"
            name="common_name"
            value="<?= htmlspecialchars($bird['common_name']) ?>"
            required
        >


        <label>Scientific Name</label>

        <input
            type="text"
            name="scientific_name"
            value="<?= htmlspecialchars($bird['scientific_name']) ?>"
            required
        >


        <label>Description</label>

        <textarea name="description"><?= htmlspecialchars($bird['description'] ?? '') ?></textarea>


        <label>Family</label>

        <select name="family_id" required>

            <?php while ($family = $families->fetch_assoc()): ?>

                <option
                    value="<?= $family['id'] ?>"
                    <?= ($bird['family_id'] == $family['id']) ? 'selected' : '' ?>
                >

                    <?= htmlspecialchars($family['family_name']) ?>

                </option>

            <?php endwhile; ?>

        </select>


        <label>Conservation Status</label>

        <select name="status_id" required>

            <?php while ($status = $statuses->fetch_assoc()): ?>

                <option
                    value="<?= $status['id'] ?>"
                    <?= ($bird['status_id'] == $status['id']) ? 'selected' : '' ?>
                >

                    <?= htmlspecialchars($status['status_name']) ?>

                </option>

            <?php endwhile; ?>

        </select>


        <label>Image URL / Image Path</label>

        <input
            type="text"
            name="image_url"
            value="<?= htmlspecialchars($bird['image_url'] ?? '') ?>"
            placeholder="images/bird.jpg"
        >


        <button type="submit" class="save-btn">
            Save Changes
        </button>

        <a href="home.php" class="cancel-btn">
            Cancel
        </a>

    </form>

</div>

</body>
</html>
