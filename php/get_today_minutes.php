<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["minutes" => 0]);
    exit;
}

$user_id = $_SESSION['user_id'];
$today = date("Y-m-d");

$stmt = $conn->prepare("SELECT total_minutes FROM streaks WHERE user_id = ? AND date = ?");
$stmt->bind_param("is", $user_id, $today);
$stmt->execute();
$stmt->bind_result($minutes);
$stmt->fetch();

echo json_encode(["minutes" => $minutes ?? 0]);
