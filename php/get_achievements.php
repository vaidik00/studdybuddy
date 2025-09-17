<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('db.php');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "User not logged in"]);
    exit();
}

$user_id = $_SESSION['user_id'];

// Fetch the achievements from the database
$stmt = $pdo->prepare("SELECT * FROM achievements WHERE user_id = :user_id");
$stmt->execute(['user_id' => $user_id]);

// Check if the query was successful
if ($stmt->errorCode() != '00000') {
    echo json_encode(["error" => "Database error: " . implode(", ", $stmt->errorInfo())]);
    exit();
}

$achievements = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Return the achievements as JSON
echo json_encode($achievements);
?>
