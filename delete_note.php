<?php
session_start();
include('db.php');

// Ensure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $note_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    // Delete the note from the database
    $query = "DELETE FROM notes WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("ii", $note_id, $user_id);

    if ($stmt->execute()) {
        header("Location: notes.php");
        exit();
    } else {
        echo "Error deleting note.";
    }
}
