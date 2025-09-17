<?php
session_start();
require 'db.php';

if (!isset($_SESSION['user_id'])) exit;

$id = $_POST['id'];
$conn->query("DELETE FROM todos WHERE id = $id AND user_id = {$_SESSION['user_id']}");
echo "Deleted";
