<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) exit;

$user_id = $_SESSION['user_id'];
$title = $_POST['title'];
$desc = $_POST['description'];
$due = $_POST['due_date'];

$stmt = $conn->prepare("INSERT INTO todos (user_id, title, description, due_date) VALUES (?, ?, ?, ?)");
$stmt->bind_param("isss", $user_id, $title, $desc, $due);
$stmt->execute();
echo "Task added";
