<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];
$today = date('Y-m-d');

$stmt = $conn->prepare("SELECT goal_minutes FROM daily_goals WHERE user_id = ? AND date = ?");
$stmt->bind_param("is", $user_id, $today);
$stmt->execute();
$stmt->bind_result($goal);
if ($stmt->fetch()) {
    echo json_encode(["goal" => $goal]);
} else {
    echo json_encode(["goal" => 60]); // default goal if not set
}
