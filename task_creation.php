<?php
// Start session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>
            alert('You must log in to access this page.');
            window.location.href = '../login.html';
          </script>";
    exit;
}

// Database connection
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "studysmart";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Variables for priority and category lists
$priority_list = ['High', 'Medium', 'Low'];
$category_list = ['Study', 'Work', 'Personal', 'Others'];

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $task_info = $_POST['task_info'];
    $priority = $_POST['priority'];
    $category = $_POST['category'];
    $task_date = $_POST['task_date'];
    $task_time = $_POST['task_time'];
    $user_id = $_SESSION['user_id']; // Use the logged-in user's ID

    // Insert task into the database
    $sql = "INSERT INTO tasks (user_id, task_info, priority, category, task_date, task_time) 
            VALUES ('$user_id', '$task_info', '$priority', '$category', '$task_date', '$task_time')";
    
    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Task created successfully.');
                window.location.href = 'task_creation.php'; // Reload the page
              </script>";
    } else {
        echo "<script>
                alert('Error creating task: " . $conn->error . "');
              </script>";
    }
}

// Retrieve all tasks for the user
$sql = "SELECT * FROM tasks WHERE user_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

// Close connection
$stmt->close();
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Creation - StudySmart</title>
    <link rel="stylesheet" href="../css/task_creation.css">
</head>
<body>
    <!-- Navigation Bar -->
    <div class="nav-bar">
        <ul>
            <li><a href="../main.php">Home</a></li>
            <li><a href="#">Notification</a></li>
            <li><a href="profile.php">Profile</a></li>
            <li><a href="logout.php">Logout</a></li>
        </ul>
    </div>

    <!-- Task Creation Form -->
    <div class="task-container">
        <h1>Create a Task</h1>
        <form method="POST" action="task_creation.php">
            <table>
                <tr>
                    <td><label for="priority">Priority</label></td>
                    <td>
                        <select name="priority" id="priority" required>
                            <option value="" disabled selected>Select Priority</option>
                            <?php
                            foreach ($priority_list as $priority_option) {
                                echo "<option value='$priority_option'>$priority_option</option>";
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><label for="category">Category</label></td>
                    <td>
                        <select name="category" id="category" required>
                            <option value="" disabled selected>Select Category</option>
                            <?php
                            foreach ($category_list as $category_option) {
                                echo "<option value='$category_option'>$category_option</option>";
                            }
                            ?>
                        </select>
                    </td>
                </tr>
                <tr>
                    <td><label for="task_info">Task Info</label></td>
                    <td><textarea name="task_info" id="task_info" required></textarea></td>
                </tr>
                <tr>
                    <td><label for="task_date">Date</label></td>
                    <td><input type="date" name="task_date" id="task_date" required></td>
                </tr>
                <tr>
                    <td><label for="task_time">Time</label></td>
                    <td><input type="time" name="task_time" id="task_time" required></td>
                </tr>
                <tr>
                    <td colspan="2">
                        <button type="submit">Create Task</button>
                    </td>
                </tr>
            </table>
        </form>

        <!-- Task Table -->
        <h2>Your Tasks</h2>
        <table>
            <tr>
                <th>Priority</th>
                <th>Category</th>
                <th>Task Info</th>
                <th>Date</th>
                <th>Time</th>
            </tr>
            <?php
            if ($result->num_rows > 0) {
                while ($task = $result->fetch_assoc()) {
                    echo "<tr>
                            <td>" . htmlspecialchars($task['priority']) . "</td>
                            <td>" . htmlspecialchars($task['category']) . "</td>
                            <td>" . htmlspecialchars($task['task_info']) . "</td>
                            <td>" . htmlspecialchars($task['task_date']) . "</td>
                            <td>" . htmlspecialchars($task['task_time']) . "</td>
                          </tr>";
                }
            } else {
                echo "<tr><td colspan='5'>No tasks found.</td></tr>";
            }
            ?>
        </table>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 StudySmart. All rights reserved.</p>
    </footer>
</body>
</html>
