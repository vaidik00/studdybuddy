<?php
session_start();
include('db.php');

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $note_content = $_POST['note'];

    // Insert the note into the database
    $query = "INSERT INTO notes (user_id, note_content) VALUES (?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("is", $user_id, $note_content);

    if ($stmt->execute()) {
        header("Location: notes.php");
        exit();
    } else {
        echo "Error saving note.";
    }
}
