
<?php
session_start();
require_once "../config/database.php";

$error = "";

if (isset($_SESSION["admin_id"])) {
    header("Location: dashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT id, username, password_hash FROM admin_users WHERE username = ?"
    );

    $stmt->bind_param("s", $username);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows === 1) {

        $admin = $result->fetch_assoc();

        if (password_verify($password, $admin["password_hash"])) {

            session_regenerate_id(true);

            $_SESSION["admin_id"] = $admin["id"];
            $_SESSION["admin_username"] = $admin["username"];

            header("Location: dashboard.php");
            exit();

        } else {
            $error = "Incorrect username or password.";
        }

    } else {
        $error = "Incorrect username or password.";
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | RIT TechFest</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">RIT <span>TECHFEST</span></div>
    <nav>
        <a href="../index.php">Home</a>
    </nav>
</header>

<section class="admin-login-section">

    <div class="admin-login-box">

        <p class="section-label">ORGANISER ACCESS</p>
        <h1>Admin Login</h1>
        <p>Sign in to manage student registrations.</p>

        <?php if ($error): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="login.php">

            <label>Username</label>
            <input type="text" name="username"
                   placeholder="Enter username" required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Enter password" required>

            <button type="submit" class="btn">
                Login
            </button>

        </form>

        <a href="../index.php" class="login-back">
            ← Back to Home
        </a>

    </div>

</section>

<footer>
    <p>© 2026 Rajeev Institute of Technology, Hassan | TechFest</p>
</footer>

</body>
</html>
