<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) {
    http_response_code(403);
    exit;
}

$user_id = $_SESSION['user_id'];
$today = date("Y-m-d");
$minutes = intval($_POST['minutes']);

$stmt = $conn->prepare("SELECT id FROM streaks WHERE user_id = ? AND date = ?");
$stmt->bind_param("is", $user_id, $today);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows > 0) {
    $stmt = $conn->prepare("UPDATE streaks SET total_minutes = total_minutes + ? WHERE user_id = ? AND date = ?");
    $stmt->bind_param("iis", $minutes, $user_id, $today);
} else {
    $stmt = $conn->prepare("INSERT INTO streaks (user_id, date, total_minutes) VALUES (?, ?, ?)");
    $stmt->bind_param("isi", $user_id, $today, $minutes);
}
$stmt->execute();
echo "Updated";
