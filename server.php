<?php
// server.php
header('Content-Type: text/plain');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect value of input field
    $email = $_POST['email'];

    if (empty($email)) {
        echo "Email is empty. Please provide an email address.";
    } else {
        // In a real application, you would save this email to a database.
        // For this example, we just echo the email back.
        // The project structure suggested a database, so you would implement the database connection here.

        // Example:
        // include 'includes/db_connect.php';
        // $sql = "INSERT INTO newsletter_subscribers (email) VALUES (?)";
        // ... (prepared statements to prevent SQL injection)

        echo "Thank you for subscribing, " . htmlspecialchars($email) . "!";
    }
} else {
    echo "Invalid request method.";
}
?>
