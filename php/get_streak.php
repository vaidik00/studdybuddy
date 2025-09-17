<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["streak" => 0]);
    exit;
}

$user_id = $_SESSION['user_id'];
$result = $conn->query("SELECT date FROM streaks WHERE user_id = $user_id AND total_minutes >= 60 ORDER BY date DESC");

$dates = [];
while ($row = $result->fetch_assoc()) {
    $dates[] = $row['date'];
}

// Count consecutive days
$streak = 0;
$today = date('Y-m-d');
foreach ($dates as $date) {
    if ($date == $today || $date == date('Y-m-d', strtotime("-$streak days"))) {
        $streak++;
    } else {
        break;
    }
}

echo json_encode(["streak" => $streak]);
