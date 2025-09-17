<?php
header('Content-Type: application/json');
session_start();
require 'db.php'; // Or your connection file

$response = [];

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'User not logged in']);
    exit;
}

$userId = $_SESSION['user_id'];
$identifier = trim($_POST['friend_identifier'] ?? '');

if (empty($identifier)) {
    echo json_encode(['error' => 'Please enter username or email']);
    exit;
}

$stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
$stmt->bind_param("ss", $identifier, $identifier);
$stmt->execute();
$result = $stmt->get_result();

if ($friend = $result->fetch_assoc()) {
    $friendId = $friend['id'];

    if ($friendId == $userId) {
        echo json_encode(['error' => 'You cannot add yourself']);
        exit;
    }

    // Check if already friends
    $check = $conn->prepare("SELECT id FROM friends WHERE user_id = ? AND friend_id = ?");
    $check->bind_param("ii", $userId, $friendId);
    $check->execute();
    if ($check->get_result()->num_rows > 0) {
        echo json_encode(['error' => 'Already friends']);
        exit;
    }

    // Insert friend
    $insert = $conn->prepare("INSERT INTO friends (user_id, friend_id) VALUES (?, ?)");
    $insert->bind_param("ii", $userId, $friendId);
    if ($insert->execute()) {
        echo json_encode(['success' => 'Friend added!']);
    } else {
        echo json_encode(['error' => 'Failed to add friend']);
    }
} else {
    echo json_encode(['error' => 'User not found']);
}
