let studyMinutes = 25;
let breakMinutes = 5;
let isBreak = false;
let interval;
let timeLeft;
let totalStudy = 0;

function fetchTodayMinutes() {
    fetch('php/get_today_minutes.php')
        .then(res => res.json())
        .then(data => {
            totalStudy = data.minutes;
            document.getElementById("todayMinutes").textContent = totalStudy;
            fetchGoalAndUpdateProgress(); // ✅ Add this line here
        });
}

function updateTimerDisplay() {
    const minutes = Math.floor(timeLeft / 60);
    const seconds = timeLeft % 60;
    document.getElementById('timerDisplay').textContent =
        `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
}

function startPomodoro() {
    if (!interval) {
        studyMinutes = parseInt(document.getElementById('studyTime').value);
        breakMinutes = parseInt(document.getElementById('breakTime').value);
        timeLeft = (isBreak ? breakMinutes : studyMinutes) * 60;
        updateTimerDisplay();

        interval = setInterval(() => {
            timeLeft--;
            updateTimerDisplay();
            if (timeLeft <= 0) {
                clearInterval(interval);
                interval = null;
                if (!isBreak) {
                    totalStudy += studyMinutes;
                    document.getElementById("todayMinutes").textContent = totalStudy;
                    updateStreak(totalStudy);
                }
                isBreak = !isBreak;
                startPomodoro();
            }
        }, 1000);
    }
}

function pausePomodoro() {
    clearInterval(interval);
    interval = null;
}

function resetPomodoro() {
    clearInterval(interval);
    interval = null;
    isBreak = false;
    timeLeft = studyMinutes * 60;
    updateTimerDisplay();
}

function updateStreak(minutes) {
    fetch('php/pomodoro.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `minutes=${minutes}`
    }).then(res => res.text())
      .then(data => {
          console.log(data);
          fetchStreakDays(); // Update streak display
      });
      fetch('php/check_achievements.php'); // ✅ Add this
}

function fetchStreakDays() {
    fetch('php/get_streak.php')
        .then(res => res.json())
        .then(data => {
            document.getElementById("streakDays").textContent = data.streak;
        });
}

fetchStreakDays();

document.getElementById("todoForm").addEventListener("submit", function(e) {
    e.preventDefault();
    const title = document.getElementById("todoTitle").value;
    const due = document.getElementById("todoDue").value;
    const desc = document.getElementById("todoDesc").value;

    fetch('php/add_todo.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `title=${encodeURIComponent(title)}&due_date=${due}&description=${encodeURIComponent(desc)}`
    }).then(() => {
        this.reset();
        loadTodos();
    });
});

function loadTodos() {
    fetch('php/get_todos.php')
        .then(res => res.json())
        .then(todos => {
            const list = document.getElementById("todoList");
            list.innerHTML = "";

            todos.forEach(todo => {
                const li = document.createElement("li");
                li.innerHTML = `
                    <strong>${todo.title}</strong> (${todo.due_date})
                    <p>${todo.description}</p>
                    <button onclick="deleteTodo(${todo.id})">❌</button>
                `;
                list.appendChild(li);
            });

            loadCalendar(todos); // Add this line to sync calendar
        });
}

function deleteTodo(id) {
    fetch('php/delete_todo.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `id=${id}`
    }).then(() => loadTodos());
}

window.onload = () => {
    fetchTodayMinutes();
    fetchStreakDays();
    loadTodos();
};

function loadCalendar(todos) {
    const calendarEl = document.getElementById('calendar');

    const events = todos.map(todo => ({
        title: todo.title,
        start: todo.due_date,
        allDay: true,
        description: todo.description,  // Include description in the event
    }));

    // Destroy previous calendar if exists
    if (window.studyCalendar) {
        window.studyCalendar.destroy();
    }

    // Create and render calendar
    window.studyCalendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        events: events,
        eventClick: function(info) {
            // Show task description in an alert or modal
            document.getElementById('taskDescription').textContent = info.event.extendedProps.description;
            document.getElementById('taskModal').style.display = 'block';
        }
    });

    window.studyCalendar.render();
}

document.getElementById("goalForm").addEventListener("submit", function (e) {
    e.preventDefault();
    const goal = parseInt(document.getElementById("goalInput").value);
    fetch('php/set_daily_goal.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `goal=${goal}`
    }).then(() => {
        fetchGoalAndUpdateProgress();
    });
});

function fetchGoalAndUpdateProgress() {
    fetch('php/get_daily_goal.php')
        .then(res => res.json())
        .then(data => {
            const goal = data.goal;
            const percentage = Math.min(100, Math.round((totalStudy / goal) * 100));
            document.getElementById("progressText").textContent = `${percentage}%`;
            document.getElementById("progressBar").style.width = `${percentage}%`;
        });
}


let faceMesh, camera, videoElement, canvasElement, canvasCtx;
let closedFrames = 0;
const EAR_THRESHOLD = 0.25;
const CLOSED_FRAMES_LIMIT = 15;
    
    function toggleDrowsinessDetection() {
        document.getElementById("webcamPreview").style.display = "block";
        document.getElementById("startDrowsiness").style.display = "none";
        document.getElementById("stopDrowsiness").style.display = "inline";
    
        videoElement = document.getElementById("webcamPreview");
    
        canvasElement = document.createElement("canvas");
        canvasCtx = canvasElement.getContext("2d");
    
        faceMesh = new FaceMesh({
            locateFile: (file) => `https://cdn.jsdelivr.net/npm/@mediapipe/face_mesh/${file}`,
        });
    
        faceMesh.setOptions({
            maxNumFaces: 1,
            refineLandmarks: true,
            minDetectionConfidence: 0.5,
            minTrackingConfidence: 0.5,
        });
    
        faceMesh.onResults(onResults);
    
        camera = new Camera(videoElement, {
            onFrame: async () => {
                await faceMesh.send({ image: videoElement });
            },
            width: 640,
            height: 480
        });
    
        camera.start();
    }
    
    function stopDrowsinessDetection() {
        camera.stop();
        document.getElementById("webcamPreview").style.display = "none";
        document.getElementById("startDrowsiness").style.display = "inline";
        document.getElementById("stopDrowsiness").style.display = "none";
        document.getElementById("drowsyWarning").style.display = "none";
        document.getElementById("alertSound").pause();
        document.getElementById("alertSound").currentTime = 0;
    }
    
    function getEAR(landmarks, left = true) {
        let eye = left
            ? [33, 160, 158, 133, 153, 144]
            : [362, 385, 387, 263, 373, 380];
    
        function dist(a, b) {
            return Math.hypot(
                landmarks[a].x - landmarks[b].x,
                landmarks[a].y - landmarks[b].y
            );
        }
    
        let vertical1 = dist(eye[1], eye[5]);
        let vertical2 = dist(eye[2], eye[4]);
        let horizontal = dist(eye[0], eye[3]);
    
        return (vertical1 + vertical2) / (2.0 * horizontal);
    }
    
    function onResults(results) {
        if (!results.multiFaceLandmarks || results.multiFaceLandmarks.length === 0) return;
    
        const landmarks = results.multiFaceLandmarks[0];
        const leftEAR = getEAR(landmarks, true);
        const rightEAR = getEAR(landmarks, false);
        const avgEAR = (leftEAR + rightEAR) / 2;
    
        if (avgEAR < EAR_THRESHOLD) {
            closedFrames++;
            if (closedFrames > CLOSED_FRAMES_LIMIT) {
                document.getElementById("drowsyWarning").style.display = "block";
                let sound = document.getElementById("alertSound");
                if (sound.paused) sound.play();
            }
        } else {
            closedFrames = 0;
            document.getElementById("drowsyWarning").style.display = "none";
            let sound = document.getElementById("alertSound");
            sound.pause();
            sound.currentTime = 0;
        }
    }
    

    document.addEventListener("DOMContentLoaded", () => {
        const addFriendForm = document.getElementById('addFriendForm');
        const friendIdentifier = document.getElementById('friendIdentifier');
        const friendMessage = document.getElementById('friendMessage');
        const friendList = document.getElementById('friendList');
        
        // Fetch friends on page load
        fetchFriends();
        
        // Add friend form handler
        addFriendForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const formData = new FormData();
            formData.append('friend_identifier', friendIdentifier.value);
        
            fetch('add_friend.php', {
                method: 'POST',
                body: formData
            })
            .then(res => res.json())
            .then(data => {
                friendMessage.textContent = data.success || data.error;
                friendMessage.style.color = data.success ? 'green' : 'red';
                if (data.success) {
                    friendIdentifier.value = '';
                    fetchFriends(); // Refresh list
                }
            });
        });
        
        function fetchFriends() {
            fetch('get_friends.php')
            .then(res => res.json())
            .then(friends => {
                console.log(friends); // Log friends data to check the response
                // Ensure friends is an array before calling .forEach
                if (Array.isArray(friends)) {
                    friendList.innerHTML = '';
                    if (friends.length === 0) {
                        friendList.innerHTML = '<p>No friends added yet.</p>';
                        return;
                    }
    
                    friends.forEach(friend => {
                        const div = document.createElement('div');
                        div.className = 'friend-card';
                        div.style.border = '1px solid #ccc';
                        div.style.padding = '10px';
                        div.style.margin = '10px 0';
                        div.style.borderRadius = '8px';
                        div.innerHTML = `
                            <strong>👤 ${friend.username}</strong><br>
                            📈 Today's Study: ${friend.today_minutes} min<br>
                            🔁 Streak: ${friend.streak} days<br>
                            🎯 Goal: ${friend.goal} min
                        `;
                        friendList.appendChild(div);
                    });
                } else if (friends.error) {
                    friendList.innerHTML = `<p>Error: ${friends.error}</p>`;
                } else if (friends.message) {
                    friendList.innerHTML = `<p>${friends.message}</p>`;
                }
            })
            .catch(error => {
                console.error('Error fetching friends:', error);
                friendList.innerHTML = '<p>Failed to load friends list.</p>';
            });
        }
    });
    
    // Function to add a new note
document.getElementById('addNoteForm').addEventListener('submit', function(event) {
    event.preventDefault();

    var noteTitle = document.getElementById('noteTitle').value;
    var noteContent = document.getElementById('noteContent').value;

    var formData = new FormData();
    formData.append('action', 'add_note');
    formData.append('note_title', noteTitle);
    formData.append('note_content', noteContent);

    // Make AJAX request to add note
    fetch('notes.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert('Note added successfully');
            loadNotes(); // Reload notes after adding
        } else {
            alert('Failed to add note');
        }
    });
});

// Function to load notes
function loadNotes() {
    fetch('notes.php?action=get_notes')
        .then(response => response.json())
        .then(data => {
            var notesList = document.getElementById('noteList');
            notesList.innerHTML = ''; // Clear the existing list

            data.notes.forEach(note => {
                var noteItem = document.createElement('li');
                noteItem.innerHTML = `
                    <strong>${note.note_title}</strong>
                    <p>${note.note_content}</p>
                    <button onclick="editNote(${note.id}, '${note.note_title}', '${note.note_content}')">Edit</button>
                    <button onclick="deleteNote(${note.id})">Delete</button>
                `;
                notesList.appendChild(noteItem);
            });
        });
}

// Function to edit a note
function editNote(noteId, noteTitle, noteContent) {
    var newTitle = prompt('Edit Title:', noteTitle);
    var newContent = prompt('Edit Content:', noteContent);

    if (newTitle && newContent) {
        var formData = new FormData();
        formData.append('action', 'edit_note');
        formData.append('note_id', noteId);
        formData.append('note_title', newTitle);
        formData.append('note_content', newContent);

        fetch('notes.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Note updated successfully');
                loadNotes(); // Reload notes after editing
            } else {
                alert('Failed to update note');
            }
        });
    }
}

// Function to delete a note
function deleteNote(noteId) {
    if (confirm('Are you sure you want to delete this note?')) {
        var formData = new FormData();
        formData.append('action', 'delete_note');
        formData.append('note_id', noteId);

        fetch('notes.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Note deleted successfully');
                loadNotes(); // Reload notes after deletion
            } else {
                alert('Failed to delete note');
            }
        });
    }
}

// Load notes when the page loads
loadNotes();
