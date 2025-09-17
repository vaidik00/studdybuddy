<?php
session_start();
header('Content-Type: application/json');
include 'db.php'; // Include the database connection

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];

// SQL query to fetch friends and their details (study minutes, streak, and goals)
$query = "SELECT u.username, u.email, 
           IFNULL(SUM(p.minutes), 0) AS today_minutes, 
           u.goal, 
           COUNT(p.date) AS streak
            FROM users u
            LEFT JOIN pomodoro_sessions p ON p.user_id = u.id AND p.date = CURDATE()
            WHERE u.id IN (SELECT friend_id FROM friends WHERE user_id = ?)
            GROUP BY u.id
";

$stmt = $conn->prepare($query);

// Handle any errors preparing the statement
if ($stmt === false) {
    // Output the error message for debugging
    echo json_encode(['error' => 'SQL prepare error: ' . $conn->error]);
    exit;
}

// Bind the user ID to the prepared statement
if (!$stmt->bind_param("i", $user_id)) {
    echo json_encode(['error' => 'Bind param error: ' . $stmt->error]);
    exit;
}

// Execute the query and check for errors
if (!$stmt->execute()) {
    // Output the execution error
    echo json_encode(['error' => 'SQL execution error: ' . $stmt->error]);
    exit;
}

$result = $stmt->get_result();
$friends = [];

// Fetch results and store them in the $friends array
while ($row = $result->fetch_assoc()) {
    $friends[] = $row;
}

// If no friends were found, return a message
if (empty($friends)) {
    echo json_encode(['message' => 'No friends found.']);
    exit;
}

// Return the list of friends
echo json_encode($friends);

// Close the statement
$stmt->close();
?>
