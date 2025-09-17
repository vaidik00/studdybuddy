<?php
session_start();
require 'db.php';

$user_id = $_SESSION['user_id'];

// Helper function to unlock achievement
function unlock($conn, $user_id, $name, $description) {
    $stmt = $conn->prepare("SELECT * FROM achievements WHERE user_id = ? AND name = ?");
    $stmt->execute([$user_id, $name]);
    if ($stmt->rowCount() == 0) {
        $insert = $conn->prepare("INSERT INTO achievements (user_id, name, description) VALUES (?, ?, ?)");
        $insert->execute([$user_id, $name, $description]);
    }
}

// ✅ 1. First Pomodoro Session
$stmt = $conn->prepare("SELECT SUM(minutes) as total FROM daily_progress WHERE user_id = ?");
$stmt->execute([$user_id]);
$total = $stmt->fetch()['total'];
if ($total >= 25) {
    unlock($conn, $user_id, "First Pomodoro", "Completed your first 25-minute Pomodoro!");
}

// ✅ 2. Daily Goal Reached
$stmt = $conn->prepare("SELECT minutes FROM daily_progress WHERE user_id = ? AND date = CURDATE()");
$stmt->execute([$user_id]);
$today = $stmt->fetchColumn();
if ($today >= 60) {
    unlock($conn, $user_id, "Focused Day", "Studied 60 minutes in a day!");
}

// ✅ 3. 3-Day Streak
$stmt = $conn->prepare("SELECT streak FROM streaks WHERE user_id = ?");
$stmt->execute([$user_id]);
$streak = $stmt->fetchColumn();
if ($streak >= 3) {
    unlock($conn, $user_id, "3-Day Streak", "Studied for 3 days in a row!");
}
if ($streak >= 5) {
    unlock($conn, $user_id, "5-Day Streak", "You're on fire! 5-day streak!");
}
if ($streak >= 7) {
    unlock($conn, $user_id, "7-Day Streak", "One whole week of productivity!");
}

// ✅ 4. To-do Master (5 tasks added)
$stmt = $conn->prepare("SELECT COUNT(*) FROM todos WHERE user_id = ?");
$stmt->execute([$user_id]);
$todoCount = $stmt->fetchColumn();
if ($todoCount >= 5) {
    unlock($conn, $user_id, "To-Do Master", "Added 5 tasks to your to-do list!");
}

echo "Achievements checked!";
