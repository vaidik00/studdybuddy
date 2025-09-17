<?php
session_start();
include('db.php'); // Include the database connection

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch user info
$query = "SELECT * FROM users WHERE id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$user_result = $stmt->get_result();
$user = $user_result->fetch_assoc();

// Fetch user study stats
$query_stats = "SELECT SUM(total_minutes) AS total_study_time FROM streaks WHERE user_id = ?";
$stmt_stats = $conn->prepare($query_stats);
$stmt_stats->bind_param("i", $user_id);
$stmt_stats->execute();
$stats_result = $stmt_stats->get_result();
$stats = $stats_result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile Page</title>
    <link rel="stylesheet" href="styles.css"> <!-- Link to your styles -->
</head>
<body>
    <div class="profile-container">
        <h2>Welcome, <?php echo $user['full_name']; ?>!</h2>
        <p>Username: <?php echo $user['username']; ?></p>
        <p>Email: <?php echo $user['email']; ?></p>

        <h3>Study Stats</h3>
        <p>Total Study Time: <?php echo $stats['total_study_time']; ?> minutes</p>
       

        <a href="edit_profile.php">Edit Profile</a>
    </div>
</body>
</html>
