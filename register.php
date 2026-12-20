
<?php
require_once "config/database.php";

$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $full_name = trim($_POST["full_name"]);
    $usn = trim($_POST["usn"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $department = trim($_POST["department"]);
    $year_of_study = trim($_POST["year_of_study"]);
    $event_name = trim($_POST["event_name"]);

    if (
        $full_name === "" || $usn === "" || $email === "" ||
        $phone === "" || $department === "" ||
        $year_of_study === "" || $event_name === ""
    ) {
        $error = "Please fill in all the fields.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } elseif (!preg_match("/^[0-9]{10,15}$/", $phone)) {
        $error = "Please enter a valid phone number.";
    } else {

        $sql = "INSERT INTO registrations
        (full_name, usn, email, phone, department, year_of_study, event_name)
        VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "sssssss",
            $full_name,
            $usn,
            $email,
            $phone,
            $department,
            $year_of_study,
            $event_name
        );

        
if ($stmt->execute()) {
    header("Location: success.php");
    exit();
} else {
    $error = "Registration failed. Please try again.";
}


        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration | RIT TechFest</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header class="navbar">
    <div class="logo">RIT <span>TECHFEST</span></div>

    <nav>
        <a href="index.php">Home</a>
        <a href="index.php#about">About</a>
        <a href="index.php#events">Events</a>
        <a href="register.php">Register</a>
    </nav>
</header>

<section class="registration-section">

    <div class="registration-heading">
        <p class="section-label">BECOME A PART OF THE EXPERIENCE</p>
        <h1>Student Registration</h1>
        <p>Fill in your details to register for RIT TechFest.</p>
    </div>

    <?php if ($success): ?>
        <div class="success-message">
            <?php echo htmlspecialchars($success); ?>
            <p>Your details have been saved successfully.</p>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="error-message">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form class="registration-form" method="POST" action="register.php">

        <label>Full Name</label>
        <input type="text" name="full_name"
               placeholder="Enter your full name" required>

        <label>USN</label>
        <input type="text" name="usn"
               placeholder="Enter your USN" required>

        <label>Email Address</label>
        <input type="email" name="email"
               placeholder="Enter your email" required>

        <label>Phone Number</label>
        <input type="tel" name="phone"
               placeholder="Enter your phone number"
               pattern="[0-9]{10,15}" required>

        <label>Department</label>
        <select name="department" required>
            <option value="">Select Department</option>
            <option value="Computer Science and Engineering">Computer Science and Engineering</option>
            <option value="Information Science and Engineering">Information Science and Engineering</option>
            <option value="Electronics and Communication Engineering">Electronics and Communication Engineering</option>
            <option value="Mechanical Engineering">Mechanical Engineering</option>
            <option value="Civil Engineering">Civil Engineering</option>
        </select>

        <label>Year of Study</label>
        <select name="year_of_study" required>
            <option value="">Select Year</option>
            <option value="1st Year">1st Year</option>
            <option value="2nd Year">2nd Year</option>
            <option value="3rd Year">3rd Year</option>
            <option value="4th Year">4th Year</option>
        </select>

        <label>Select Event</label>
        <select name="event_name" required>
            <option value="">Choose an Event</option>
            <option value="Technical Events">Technical Events</option>
            <option value="Creative Challenges">Creative Challenges</option>
            <option value="Team Competitions">Team Competitions</option>
        </select>

        <button type="submit" class="btn">
            Submit Registration
        </button>

    </form>

    <div class="back-link">
        <a href="index.php">← Back to Home</a>
    </div>

</section>

<footer>
    <p>© 2026 Rajeev Institute of Technology, Hassan | TechFest</p>
</footer>

</body>
</html>
