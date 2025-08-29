<?php
include 'connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Check if username exists
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        // Username already exists
        echo "<p style='color:red;'>Username already taken. Please choose a different one.</p>";
        echo '<p><a href="register.html">Back to Register</a></p>';
        $stmt->close();
        exit;
    }
    $stmt->close();

    // Check password strength
    if (strlen($password) < 6 || !preg_match("/[0-9]/", $password) || !preg_match("/[A-Z]/", $password)) {
        echo "<p style='color:red;'>Password too weak. Must be at least 6 chars, include one number and one uppercase letter.</p>";
        echo '<p><a href="register.html">Back to Register</a></p>';
        exit;
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert user
    $stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $username, $hashed_password);
    if ($stmt->execute()) {
        echo "<p>Registration successful!</p>";
        echo '<p><a href="login.php">Go to Login</a></p>';
    } else {
        echo "Registration failed: " . $stmt->error;
    }
    $stmt->close();
}
?>
