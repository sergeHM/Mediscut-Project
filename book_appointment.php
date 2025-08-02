<?php
// Start a session
session_start();

// Check if the user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // If not logged in, redirect to login page
    header("Location: login.html");
    exit;
}

// Database credentials - **REMEMBER TO UPDATE THESE!**
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "appointment_system";

// Create database connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize user input
    $user_id = $_SESSION['user_id'];
    $appointment_date = htmlspecialchars(trim($_POST['appointment_date']));
    $appointment_time = htmlspecialchars(trim($_POST['appointment_time']));
    $purpose = htmlspecialchars(trim($_POST['purpose']));

    // Prepare an SQL statement
    $stmt = $conn->prepare("INSERT INTO appointments (user_id, appointment_date, appointment_time, purpose) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $appointment_date, $appointment_time, $purpose);

    // Execute the statement
   if ($stmt->execute()) {
    echo '
    <div style="
        padding: 20px;
        margin: 30px auto;
        max-width: 500px;
        background-color: #d1fae5;
        color: #065f46;
        border: 1px solid #10b981;
        border-radius: 10px;
        font-family: Arial, sans-serif;
        text-align: center;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        transition: opacity 0.5s ease-in-out;
    " id="successMsg">
        🎉 Appointment booked successfully! You will be redirected shortly...
    </div>

    <script>
        setTimeout(function() {
            // Fade out the message
            const msg = document.getElementById("successMsg");
            if (msg) {
                msg.style.opacity = "0";
            }
        }, 9000); // fade out before redirect

        setTimeout(function() {
            window.location.href = "appointment.php";
        }, 3000); // redirect after 3 seconds
    </script>
    ';
} else {
    echo '
    <div style="
        padding: 20px;
        margin: 30px auto;
        max-width: 500px;
        background-color: #fee2e2;
        color: #991b1b;
        border: 1px solid #f87171;
        border-radius: 10px;
        font-family: Arial, sans-serif;
        text-align: center;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    ">
        ❌ Error: ' . htmlspecialchars($stmt->error) . '
    </div>
    ';
}


    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>
