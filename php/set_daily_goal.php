<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];
$goal = $_POST['goal'];
$today = date('Y-m-d');

// Insert or update
$stmt = $conn->prepare("INSERT INTO daily_goals (user_id, goal_minutes, date)
                        VALUES (?, ?, ?)
                        ON DUPLICATE KEY UPDATE goal_minutes = VALUES(goal_minutes)");
$stmt->bind_param("iis", $user_id, $goal, $today);
$stmt->execute();
echo "Goal set!";
