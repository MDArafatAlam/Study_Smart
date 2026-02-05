<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$servername = "localhost";  // Localhost if using XAMPP
$username = "root";         // Default MySQL username for XAMPP
$password = "";             // Default MySQL password for XAMPP
$dbname = "studysmart";     // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Retrieve form data
$first_name = $_POST['first_name'];
$last_name = $_POST['last_name'];
$email = $_POST['email'];
$mobile_number = $_POST['mobile_number'];
$school_info = $_POST['school_info'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

// Check if passwords match
if ($password !== $confirm_password) {
    echo "<div style='text-align: center; margin-top: 20%; font-family: Arial, sans-serif;'>
            <h2 style='color: red;'>Error: Passwords do not match!</h2>
          </div>";
    exit;
}

// Hash the password
$password_hash = password_hash($password, PASSWORD_BCRYPT);

// Insert data into database
$sql = "INSERT INTO users (first_name, last_name, email, mobile_number, school_info, password_hash)
        VALUES ('$first_name', '$last_name', '$email', '$mobile_number', '$school_info', '$password_hash')";

if ($conn->query($sql) === TRUE) {
    echo "<div style='
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.7);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            z-index: 9999;'>
            <div style='
                background: #fff;
                padding: 20px 40px;
                text-align: center;
                border-radius: 10px;
                box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);'>
                <h1 style='color: green;'>Sign Up Successful!</h1>
                <p style='color: #555;'>Redirecting to Home...</p>
            </div>
          </div>
          <script>
            setTimeout(function() {
                window.location.href = '../index.html';
            }, 3000); // Redirect after 3 seconds
          </script>";
} else {
    echo "<div style='text-align: center; margin-top: 20%; font-family: Arial, sans-serif;'>
            <h2 style='color: red;'>Error inserting data: " . $conn->error . "</h2>
          </div>";
    exit;
}

// Close connection
$conn->close();
?>
