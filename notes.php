<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Database connection
try {
    $pdo = new PDO("mysql:host=localhost;dbname=studybuddy", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
    exit;
}

// Handle Add Note
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_note'])) {
    $note_title = $_POST['note_title'];
    $note_content = $_POST['note_content'];
    $user_id = $_SESSION['user_id']; // Get the logged-in user ID

    if (!empty($note_title) && !empty($note_content)) {
        $stmt = $pdo->prepare("INSERT INTO notes (user_id, note_title, note_content) VALUES (?, ?, ?)");
        $stmt->execute([$user_id, $note_title, $note_content]);
    } else {
        echo "Title and content cannot be empty!";
    }
}

// Handle Edit Note
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_note'])) {
    $note_id = $_POST['note_id'];
    $note_title = $_POST['note_title'];
    $note_content = $_POST['note_content'];

    if (!empty($note_title) && !empty($note_content)) {
        $stmt = $pdo->prepare("UPDATE notes SET note_title = ?, note_content = ? WHERE id = ? AND user_id = ?");
        $stmt->execute([$note_title, $note_content, $note_id, $_SESSION['user_id']]);
    } else {
        echo "Title and content cannot be empty!";
    }
}

// Handle Delete Note
if (isset($_GET['delete_note'])) {
    $note_id = $_GET['delete_note'];
    $stmt = $pdo->prepare("DELETE FROM notes WHERE id = ? AND user_id = ?");
    $stmt->execute([$note_id, $_SESSION['user_id']]);
}

// Get all notes for the logged-in user
$stmt = $pdo->prepare("SELECT * FROM notes WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$notes = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes - StudyBuddy</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #e8f5e9, #f1f8f5);
            color: #2e7d32;
            margin: 0;
            padding: 20px;
        }

        h2, h3 {
            font-family: 'Poppins', sans-serif;
            color: #1b5e20;
        }

        h2 {
            text-align: center;
            font-size: 2.5rem;
            margin-bottom: 30px;
        }

        form {
            background: #ffffff;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 6px 20px rgba(76, 175, 80, 0.15);
            margin-bottom: 30px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        input[type="text"], textarea {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #c8e6c9;
            border-radius: 10px;
            font-size: 1rem;
            background: #f9fff9;
            color: #1b5e20;
        }

        button {
            background: linear-gradient(to right, #66bb6a, #43a047);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #388e3c;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        }

        ul {
            list-style: none;
            padding: 0;
            max-width: 800px;
            margin: auto;
        }

        li {
            background: #ffffff;
            margin-bottom: 20px;
            padding: 20px;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(46, 125, 50, 0.1);
        }

        li strong {
            display: block;
            font-size: 1.3rem;
            margin-bottom: 10px;
        }

        li p {
            margin-bottom: 10px;
            white-space: pre-wrap;
        }

        a {
            text-decoration: none;
            color: #2e7d32;
            font-weight: bold;
            margin-right: 10px;
        }

        a:hover {
            text-decoration: underline;
        }

        p.message {
            text-align: center;
            font-size: 1.1rem;
            margin-top: 30px;
            color: #1b5e20;
        }

        @media (max-width: 768px) {
            h2 { font-size: 2rem; }
            form, ul { width: 90%; }
        }
    </style>
</head>
<body>

<h2>📝 My Notes</h2>

<!-- Add Note Form -->
<h3 style="text-align: center;">Add New Note</h3>
<form action="notes.php" method="POST">
    <input type="text" name="note_title" placeholder="Note Title" required>
    <textarea name="note_content" placeholder="Note Content" required></textarea>
    <button type="submit" name="add_note">Add Note</button>
</form>

<h3 style="text-align: center;">Your Notes</h3>
<?php if ($notes): ?>
    <ul>
        <?php foreach ($notes as $note): ?>
            <li>
                <strong><?php echo htmlspecialchars($note['note_title']); ?></strong>
                <p><?php echo nl2br(htmlspecialchars($note['note_content'])); ?></p>
                <a href="notes.php?edit_note=<?php echo $note['id']; ?>">✏️ Edit</a>
                <a href="notes.php?delete_note=<?php echo $note['id']; ?>" onclick="return confirm('Are you sure you want to delete this note?')">🗑️ Delete</a>
            </li>
        <?php endforeach; ?>
    </ul>
<?php else: ?>
    <p class="message">You have no notes yet.</p>
<?php endif; ?>

<?php
// Handle Edit Note Form
if (isset($_GET['edit_note'])) {
    $note_id = $_GET['edit_note'];
    $stmt = $pdo->prepare("SELECT * FROM notes WHERE id = ? AND user_id = ?");
    $stmt->execute([$note_id, $_SESSION['user_id']]);
    $note = $stmt->fetch();

    if ($note) {
        echo '<h3 style="text-align: center;">Edit Note</h3>';
        echo '<form action="notes.php" method="POST">
                <input type="hidden" name="note_id" value="' . $note['id'] . '">
                <input type="text" name="note_title" value="' . htmlspecialchars($note['note_title']) . '" required>
                <textarea name="note_content" required>' . htmlspecialchars($note['note_content']) . '</textarea>
                <button type="submit" name="edit_note">Update Note</button>
            </form>';
    } else {
        echo '<p class="message">Note not found or you do not have permission to edit it.</p>';
    }
}
?>

</body>
</html>
