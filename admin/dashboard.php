
<?php
session_start();

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

require_once "../config/database.php";

// Get total registrations
$total_result = $conn->query(
    "SELECT COUNT(*) AS total FROM registrations"
);

$total_row = $total_result->fetch_assoc();
$total_registrations = $total_row["total"];

// Get total events selected
$event_result = $conn->query(
    "SELECT COUNT(DISTINCT event_name) AS total FROM registrations"
);

$event_row = $event_result->fetch_assoc();
$total_events = $event_row["total"];

// Get all student registrations

// Search student registrations
$search = trim($_GET["search"] ?? "");

if ($search !== "") {

    $search_value = "%" . $search . "%";

    $stmt = $conn->prepare(
        "SELECT * FROM registrations
         WHERE full_name LIKE ?
         OR usn LIKE ?
         OR email LIKE ?
         OR department LIKE ?
         OR event_name LIKE ?
         ORDER BY registered_at DESC"
    );

    $stmt->bind_param(
        "sssss",
        $search_value,
        $search_value,
        $search_value,
        $search_value,
        $search_value
    );

    $stmt->execute();
    $registrations = $stmt->get_result();

} else {

    $registrations = $conn->query(
        "SELECT * FROM registrations ORDER BY registered_at DESC"
    );

}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | TechFest</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">RIT <span>TECHFEST</span></div>

    <nav>
        <a href="../index.php">View Website</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<section class="admin-dashboard">

    <h1>Admin Dashboard</h1>

    <p>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["admin_username"]); ?>!
    </p>

    <!-- Dashboard Summary Cards -->

    <div class="dashboard-card">
        <h2>Total Registrations</h2>
        <p><?php echo $total_registrations; ?></p>
    </div>

    <div class="dashboard-card">
        <h2>Events Selected</h2>
        <p><?php echo $total_events; ?></p>
    </div>

    <!-- Student Registration Table -->

    <h2>Student Registrations</h2>

<form method="GET" class="admin-search-form">

    <input
        type="text"
        name="search"
        placeholder="Search by name, USN, email or event..."
        value="<?php echo htmlspecialchars($search); ?>"
    >

    <button type="submit" class="btn">Search</button>

    <a href="dashboard.php" class="btn">Clear</a>

</form>


    <div class="table-container">

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>USN</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Department</th>
                <th>Year</th>
                <th>Event</th>
                <th>Date</th>
            </tr>

            <?php if ($registrations && $registrations->num_rows > 0): ?>

                <?php while ($row = $registrations->fetch_assoc()): ?>

                    <tr>
                        <td><?php echo htmlspecialchars($row["id"]); ?></td>
                        <td><?php echo htmlspecialchars($row["full_name"]); ?></td>
                        <td><?php echo htmlspecialchars($row["usn"]); ?></td>
                        <td><?php echo htmlspecialchars($row["email"]); ?></td>
                        <td><?php echo htmlspecialchars($row["phone"]); ?></td>
                        <td><?php echo htmlspecialchars($row["department"]); ?></td>
                        <td><?php echo htmlspecialchars($row["year_of_study"]); ?></td>
                        <td><?php echo htmlspecialchars($row["event_name"]); ?></td>
                        <td><?php echo htmlspecialchars($row["registered_at"]); ?></td>
                    </tr>

                <?php endwhile; ?>

            <?php else: ?>

                <tr>
                    <td colspan="9">No registrations found.</td>
                </tr>

            <?php endif; ?>

        </table>

    </div>

</section>

</body>
</html>
