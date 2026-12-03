
<?php
session_start();
require_once "database.php";

// Check if admin is already logged in
if (!empty($_SESSION['admin_logged_in'])) {
    header("Location: home.php");
    exit;
}

$error = "";

// When the login button is clicked
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST['username']);
    $password = $_POST['password'];

    // Check username in database
    $stmt = $connection->prepare(
        "SELECT id, username, password FROM admin WHERE username = ?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();

    // Verify password
    if ($admin && password_verify($password, $admin['password'])) {

        session_regenerate_id(true);

        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];

        header("Location: home.php");
        exit;

    } else {

        $error = "Invalid username or password!";

    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin Login | EndemiDex</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div class="login-container">

        <h1>🐦 Admin Login</h1>

        <p>Welcome to EndemiDex!</p>

        <?php if (!empty($error)): ?>
            <p class="login-error">
                <?= htmlspecialchars($error) ?>
            </p>
        <?php endif; ?>

        <form action="log_in.php" method="POST">

            <label>Username</label>

            <input
                type="text"
                name="username"
                placeholder="Enter username"
                required
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Enter password"
                required
            >

            <button type="submit" class="login-submit">
                Login
            </button>

        </form>

        <a href="home.php" class="back-home">
            Back to Home
        </a>

    </div>

</body>
</html>
