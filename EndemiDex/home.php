
<?php
session_start();
require_once "database.php";

// Check if admin is logged in.
// Use the same session variable in your admin login.
$isAdmin = !empty($_SESSION['admin_logged_in']);

// Get search and filter values
$search = trim($_GET['search'] ?? '');
$family_id = (int)($_GET['family'] ?? 0);
$status_id = (int)($_GET['status'] ?? 0);

// Get all families
$familyQuery = "SELECT id, family_name FROM family ORDER BY family_name ASC";
$families = $connection->query($familyQuery);

// Get all conservation statuses
$statusQuery = "SELECT id, status_name FROM conservation_status ORDER BY status_name ASC";
$statuses = $connection->query($statusQuery);

// Build the species query
$sql = "SELECT
            species.id,
            species.common_name,
            species.scientific_name,
            species.description,
            species.image_url,
            species.source_url,
            family.family_name,
            family.id AS family_id,
            conservation_status.status_name,
            conservation_status.id AS status_id
        FROM species
        INNER JOIN family
            ON species.family_id = family.id
        INNER JOIN conservation_status
            ON species.status_id = conservation_status.id
        WHERE 1=1";

// Search by common or scientific name
if ($search !== '') {
    $safeSearch = $connection->real_escape_string($search);

    $sql .= " AND (
                species.common_name LIKE '%$safeSearch%'
                OR species.scientific_name LIKE '%$safeSearch%'
              )";
}

// Filter by family
if ($family_id > 0) {
    $sql .= " AND species.family_id = $family_id";
}

// Filter by conservation status
// Filter by conservation status
if ($status_id > 0) {
    $sql .= " AND species.status_id = $status_id";
}

// CUSTOM ORDER
$sql .= " ORDER BY CASE
    WHEN species.common_name = 'Indigo-banded Kingfisher' THEN 1
    WHEN species.common_name = 'Luzon Bleeding-heart' THEN 2
    WHEN species.common_name = 'Luzon Hornbill' THEN 3
    WHEN species.common_name = 'Mindanao Bleeding-heart' THEN 4
    WHEN species.common_name = 'Mindanao Hornbill' THEN 5
    WHEN species.common_name = 'Mindoro Bleeding-heart' THEN 6
    WHEN species.common_name = 'Mindoro Hornbill' THEN 7
    WHEN species.common_name = 'Negros Bleeding-heart' THEN 8
    WHEN species.common_name = 'Palawan Hornbill' THEN 9
    WHEN species.common_name = 'Philippine Cockatoo' THEN 10
    WHEN species.common_name = 'Philippine Duck' THEN 11
    WHEN species.common_name = 'Philippine Dwarf-Kingfisher' THEN 12
    WHEN species.common_name = 'Philippine Eagle' THEN 13
    WHEN species.common_name = 'Philippine Eagle-owl' THEN 14
    WHEN species.common_name = 'Philippine Trogon' THEN 15
    WHEN species.common_name = 'Rufous Hornbill' THEN 16
    WHEN species.common_name = 'Sulu Bleeding-heart' THEN 17
    WHEN species.common_name = 'Sulu Hornbill' THEN 18
    WHEN species.common_name = 'Visayan Hornbill' THEN 19
    WHEN species.common_name = 'Writhed Hornbill' THEN 20
    ELSE 21
END ASC";

$result = $connection->query($sql);
if (!$result) {
    die("Database error: " . htmlspecialchars($connection->error));
}

$totalResults = $result->num_rows;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Birds | EndemiDex</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<!-- NAVIGATION BAR -->

<nav class="navbar">
    <div class="logo">🐦 EndemiDex</div>

    <div class="nav-links">
        <a href="home.php">Home</a>
        <a href="about.php" class="active">About</a>

        <?php if ($isAdmin): ?>
            <a href="log_out.php">Logout</a>
        <?php else: ?>
            <a href="log_in.php">Login</a>
        <?php endif; ?>
    </div>
</nav>


<main class="home-page">

    <!-- PAGE HEADING -->

    <main class="hero">

        <p class="tagline">
            DISCOVER THE WILDLIFE OF THE PHILIPPINES
        </p>

        <h1>
            Explore Philippine<br>
            <span>Endemic Birds</span>
        </h1>

        <p class="description">
            Discover, explore, and learn about the unique bird species
            that can only be found in the Philippines.
        </p>

    </main>


    <!-- DATABASE CONTAINER -->

    <div class="database-container">

        <div class="database-header">

            <h2 class="database-title">
                Bird Species Database
            </h2>

            <?php if ($isAdmin): ?>

                <button type="button" class="add-species-btn" onclick="openAddModal()">
                    + Add Species
                </button>

            <?php endif; ?>

        </div>


        <!-- SEARCH AND FILTER FORM -->

        <form action="home.php" method="GET" class="bird-filter">

            <input
                type="text"
                name="search"
                placeholder="Search bird species..."
                value="<?= htmlspecialchars($search) ?>"
            >


            <button type="submit" class="filter-btn">
                Search
            </button>

            <a href="home.php" class="reset-btn">
                Reset
            </a>

        </form>


        <!-- TOTAL RESULTS -->

        <p class="result-count">

            Total Results:
            <strong><?= $totalResults ?></strong>
            species

        </p>


        <!-- BIRD TABLE -->

        <div class="table-wrapper">

            <table class="birds-table">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Birds</th>
                        <th>Common Name</th>
                        <th>Scientific Name</th>
                        <th>Family</th>
                        <th>Conservation Status</th>
                        <th>Description</th>

                        <?php if ($isAdmin): ?>
                            <th>Actions</th>
                        <?php endif; ?>

                    </tr>

                </thead>


                <tbody>

    <?php if ($totalResults > 0): ?>

        <?php $displayNumber = 1; ?>

        <?php while ($bird = $result->fetch_assoc()): ?>

                            <tr>

                                <!-- ID -->

                                <td>
                                    <?= $displayNumber++ ?>
                                </td>


                                <!-- IMAGE -->

                                <td>

                                    <?php if (!empty($bird['image_url'])): ?>

                                        <img
                                            src="<?= htmlspecialchars($bird['image_url']) ?>"
                                            alt="<?= htmlspecialchars($bird['common_name']) ?>"
                                            class="bird-table-image"
                                        >

                                    <?php else: ?>

                                        <div class="no-image">
                                            No Image
                                        </div>

                                    <?php endif; ?>

                                </td>


                                <!-- COMMON NAME -->

                                <td class="common-name">

                                    <?= htmlspecialchars($bird['common_name']) ?>

                                </td>


                                <!-- SCIENTIFIC NAME -->

                                <td class="scientific-name">

                                    <?= htmlspecialchars($bird['scientific_name']) ?>

                                </td>


                                <!-- FAMILY -->

                                <td>

                                    <?= htmlspecialchars($bird['family_name']) ?>

                                </td>


                                <!-- CONSERVATION STATUS -->

                                <td>

                                    <span class="status-label">

                                        <?= htmlspecialchars($bird['status_name']) ?>

                                    </span>

                                </td>

<!-- DESCRIPTION AND SOURCE -->

<td class="description-cell">

    <p>
        <?= htmlspecialchars($bird['description'] ?? '') ?>
    </p>

    <?php if (!empty($bird['source_url'])): ?>

        <a
            href="<?= htmlspecialchars($bird['source_url']) ?>"
            target="_blank"
            rel="noopener noreferrer"
            class="source-link"
        >
            View Source ↗
        </a>

    <?php else: ?>

        <small>No source added yet.</small>

    <?php endif; ?>

</td>


                                <!-- ADMIN ACTIONS -->

                                <?php if ($isAdmin): ?>

                                    <td>

                                        <div class="action-buttons">

                                            <a
                                                href="edit.php?id=<?= $bird['id'] ?>"
                                                class="edit-btn"
                                            >
                                                Edit
                                            </a>


                                            <form
                                                action="delete.php"
                                                method="POST"
                                                onsubmit="return confirm('Are you sure you want to delete this bird species?');"
                                            >

                                                <input
                                                    type="hidden"
                                                    name="id"
                                                    value="<?= $bird['id'] ?>"
                                                >

                                                <button
                                                    type="submit"
                                                    class="delete-btn"
                                                >
                                                    Delete
                                                </button>

                                            </form>

                                        </div>

                                    </td>

                                <?php endif; ?>

                            </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>

                            <td
                                colspan="<?= $isAdmin ? 8 : 7 ?>"
                                class="no-results"
                            >

                                No bird species found.

                                Try another search or filter.

                            </td>

                        </tr>

                    <?php endif; ?>

                </tbody>

            </table>

        </div>

    </div>

</main>


<!-- ADD SPECIES MODAL -->
<div id="addSpeciesModal" class="modal">

    <div class="modal-content">

        <div class="modal-header">
            <div>
                <h2>Add New Bird Species</h2>
                <p>Fill in the details to add a bird to EndemiDex.</p>
            </div>

            <span class="close-modal" onclick="closeAddModal()">&times;</span>
        </div>

        <form method="POST" action="add_species.php">

            <div class="form-section">
                <h3>Basic Information</h3>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Scientific Name *</label>
                        <input type="text" name="scientific_name"
                               placeholder="e.g. Pithecophaga jefferyi" required>
                    </div>

                    <div class="form-group">
                        <label>Common Name *</label>
                        <input type="text" name="common_name"
                               placeholder="Enter common name" required>
                    </div>

                    <div class="form-group full-width">
                        <label>Description</label>
                        <textarea name="description"
                                  placeholder="Write a short description of the bird..."></textarea>
                    </div>

                    <div class="form-group full-width">
                        <label>Habitat</label>
                        <textarea name="habitat"
                                  placeholder="Describe the bird's natural habitat..."></textarea>
                    </div>

                </div>
            </div>

            <div class="form-section">
                <h3>Classification</h3>

                <div class="form-grid">

                    <div class="form-group">
                        <label>Family *</label>
                        <select name="family_id" required>
                            <option value="">Select Family</option>
                            <?php
                            $families = $connection->query("SELECT * FROM family ORDER BY family_name");
                            while ($family = $families->fetch_assoc()):
                            ?>
                                <option value="<?php echo $family['id']; ?>">
                                    <?php echo htmlspecialchars($family['family_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Conservation Status *</label>
                        <select name="status_id" required>
                            <option value="">Select Status</option>
                            <?php
                            $statuses = $connection->query("SELECT * FROM conservation_status ORDER BY status_name");
                            while ($status = $statuses->fetch_assoc()):
                            ?>
                                <option value="<?php echo $status['id']; ?>">
                                    <?php echo htmlspecialchars($status['status_name']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Endemic Status *</label>
                        <select name="is_endemic" required>
                            <option value="Yes">Yes - Endemic</option>
                            <option value="No">No</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Image URL</label>
                        <input type="text" name="image_url"
                               placeholder="Enter image URL">
                    </div>

                </div>
            </div>

            <div class="modal-actions">
                <button type="button" class="cancel-btn"
                        onclick="closeAddModal()">Cancel</button>

                <button type="submit" class="save-btn">
                    + Add Species
                </button>
            </div>

        </form>

    </div>
</div>



<script>
function openAddModal() {
    const modal = document.getElementById("addSpeciesModal");

    modal.style.cssText = `
        display: flex !important;
        position: fixed !important;
        top: 0 !important;
        left: 0 !important;
        width: 100vw !important;
        height: 100vh !important;
        z-index: 9999999 !important;
        background: rgba(0,0,0,0.8) !important;
        justify-content: center !important;
        align-items: center !important;
    `;

    modal.querySelector(".modal-content").style.cssText = `
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
        background: white !important;
        color: black !important;
        width: 700px !important;
        max-width: 90vw !important;
        max-height: 90vh !important;
        overflow-y: auto !important;
        padding: 30px !important;
        border-radius: 15px !important;
    `;
}

function closeAddModal() {
    document.getElementById("addSpeciesModal").style.display = "none";
}
</script>

</body>
</html>

