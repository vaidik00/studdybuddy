<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - StudyBuddy</title>

    <!-- FullCalendar -->
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet" />

    <!-- MediaPipe -->
    <script src="https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/face_mesh.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@mediapipe/camera_utils/camera_utils.js"></script>

    <!-- Script -->
    <script src="js/script.js" defer></script>

 <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=Poppins:wght@300;400;600&display=swap');

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Inter', sans-serif;
        background: linear-gradient(135deg, #e8f5e9, #f1f8f5);
        color: #2e7d32;
        line-height: 1.6;
        padding: 20px;
        min-height: 100vh;
        transition: background 0.5s ease;
    }

    h2, h3, h4 {
        font-family: 'Poppins', sans-serif;
        color: #1b5e20;
        margin-bottom: 15px;
    }

    h2 {
        font-size: 2.4rem;
        text-align: center;
        animation: fadeIn 1s ease-in;
    }

    h3 {
        font-size: 1.5rem;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    @keyframes scaleIn {
        from { transform: scale(0.95); opacity: 0; }
        to { transform: scale(1); opacity: 1; }
    }

    @keyframes pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.05); }
        100% { transform: scale(1); }
    }

    .card {
        background: #ffffff;
        border-radius: 16px;
        padding: 24px;
        margin: 20px 0;
        box-shadow: 0 6px 20px rgba(46, 125, 50, 0.1);
        animation: scaleIn 0.6s ease-out;
        transition: transform 0.3s;
    }

    .card:hover {
        transform: translateY(-3px);
    }

    button, input[type="submit"] {
        background: linear-gradient(to right, #66bb6a, #43a047);
        color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease-in-out;
    }

    button:hover, input[type="submit"]:hover {
        background: #388e3c;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
        transform: translateY(-2px);
    }

    input[type="text"], input[type="number"], input[type="date"], textarea {
        width: 100%;
        padding: 10px;
        margin: 8px 0;
        border: 1px solid #c8e6c9;
        border-radius: 8px;
        font-size: 1rem;
        background: #f9fff9;
        color: #1b5e20;
    }

    textarea {
        resize: vertical;
        min-height: 100px;
    }

    #timerDisplay {
        font-size: 3rem;
        font-weight: 700;
        color: #2e7d32;
        text-align: center;
        margin: 20px 0;
        animation: pulse 2s infinite;
    }

    #progressBar {
        height: 20px;
        width: 0%;
        background-color: #66bb6a;
        border-radius: 5px;
        transition: width 0.5s ease-in-out;
    }

    .progress-container {
        width: 100%;
        background-color: #e0f2f1;
        border-radius: 5px;
        overflow: hidden;
    }

    #todoList {
        list-style: none;
    }

    #todoList li {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px;
        border-bottom: 1px solid #eee;
    }

    #calendar {
        background: #ffffff;
        border-radius: 12px;
        padding: 10px;
        margin-top: 20px;
        box-shadow: 0 4px 15px rgba(76, 175, 80, 0.1);
    }

    .fc {
        font-family: 'Inter', sans-serif;
    }

    .fc .fc-toolbar {
        background: #f1f8f5;
        border-radius: 8px;
        padding: 10px;
    }

    .fc .fc-daygrid-day {
        background: #ffffff;
        border-radius: 4px;
        transition: transform 0.2s;
    }

    .fc .fc-daygrid-day:hover {
        transform: scale(1.02);
    }

    .fc .fc-event {
        background-color: #43a047;
        border-color: #43a047;
        color: #ffffff;
    }

    #taskModal {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0, 0, 0, 0.4);
        display: flex; justify-content: center; align-items: center;
        z-index: 1000;
    }

    #taskModal > div {
        background: #ffffff;
        padding: 20px;
        border-radius: 12px;
        max-width: 500px;
        width: 90%;
    }

    #webcamPreview {
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(76, 175, 80, 0.3);
        border: 3px solid #66bb6a;
    }

    #drowsyWarning {
        position: fixed;
        top: 10px;
        left: 50%;
        transform: translateX(-50%);
        background: #e53935;
        color: white;
        padding: 10px 20px;
        font-size: 18px;
        border-radius: 5px;
        z-index: 1000;
        box-shadow: 0 4px 10px rgba(229, 57, 53, 0.2);
    }

    #friendList {
        max-height: 200px;
        overflow-y: auto;
    }

    @media (max-width: 768px) {
        h2 { font-size: 1.8rem; }
        #timerDisplay { font-size: 2.5rem; }
        button, input, textarea { font-size: 0.9rem; }
        #webcamPreview { width: 150px; }
        .fc .fc-toolbar { flex-direction: column; gap: 10px; }
    }
</style>

</head>
<body>

    <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>
    <p>This is your StudyBuddy Dashboard.</p>

    <div class="card">
        <h3>Pomodoro Timer</h3>
        <label>Study Time: <input type="number" id="studyTime" value="25"></label>
        <label>Break Time: <input type="number" id="breakTime" value="5"></label>
        <h1 id="timerDisplay">25:00</h1>
        <button onclick="startPomodoro()">Start</button>
        <button onclick="pausePomodoro()">Pause</button>
        <button onclick="resetPomodoro()">Reset</button>
        <p id="pomodoroStatus"></p>
        <p><strong>Today’s Study Minutes:</strong> <span id="todayMinutes">0</span> / 60</p>
        <p><strong>Streak:</strong> <span id="streakDays">Loading...</span> days</p>
    </div>

    <div class="card">
        <h3>🎯 Daily Study Goal</h3>
        <form id="goalForm">
            <input type="number" id="goalInput" placeholder="Enter goal in minutes">
            <button type="submit">Set Goal</button>
        </form>
        <p><strong>Progress:</strong> <span id="progressText">0%</span></p>
        <div class="progress-container"><div id="progressBar"></div></div>
    </div>

    <div class="card">
        <h3>📝 To-Do List</h3>
        <form id="todoForm">
            <input type="text" id="todoTitle" placeholder="Task Title" required>
            <input type="date" id="todoDue" required>
            <textarea id="todoDesc" placeholder="Task Description"></textarea>
            <button type="submit">Add Task</button>
        </form>
        <ul id="todoList"></ul>
    </div>

    <div class="card">
        <h3>📅 Calendar</h3>
        <div id="calendar"></div>
    </div>

    <div class="card">
        <a href="notes.php"><button>Go to My Notes</button></a>
    </div>

    <div class="card">
    <h3>🧠 Drowsiness Detection</h3>
    <button id="startDrowsiness" onclick="toggleDrowsinessDetection()">Start Drowsiness Detection</button>
    <button id="stopDrowsiness" onclick="stopDrowsinessDetection()" style="display: none;">Stop Drowsiness Detection</button>
<!-- Webcam Preview -->
<video id="webcamPreview" width="200" autoplay muted style="display: none; position: fixed; bottom: 20px; right: 20px; border: 3px solid #4CAF50; border-radius: 10px;"></video>

<!-- Drowsy Alert Banner -->
<div id="drowsyWarning" style="display: none; position: fixed; top: 10px; left: 50%; transform: translateX(-50%); background: red; color: white; padding: 10px 20px; font-size: 18px; border-radius: 5px; z-index: 1000;">
    😴 You seem drowsy! Take a quick break!
</div>

    <audio id="alertSound" src="alert-sound.mp3" preload="auto"></audio>
    </div>

    <div class="card">
        <h3>👥 Friend System</h3>
        <form id="addFriendForm">
            <input type="text" id="friendIdentifier" placeholder="Enter friend's username or email" required>
            <button type="submit">Add Friend</button>
        </form>
        <p id="friendMessage"></p>
        <h4>My Friends</h4>
        <div id="friendList"><p>Loading friends...</p></div>
    </div>

</body>
</html>
