<?php
// Start the session to handle user authentication
session_start();

// Include the database connection file
require_once 'db.php';

// Check if the user is already logged in
if (isset($_SESSION['user_id'])) {
    // If the user is logged in, return a JSON response indicating success
    echo json_encode(array('status' => 'success', 'message' => 'User is already logged in'));
    exit;
}

// Handle the login action
if (isset($_POST['action']) && $_POST['action'] == 'login') {
    // Check if the required fields are set
    if (!isset($_POST['username']) || !isset($_POST['password'])) {
        // If the required fields are not set, return a JSON response indicating failure
        echo json_encode(array('status' => 'failure', 'message' => 'Username and password are required'));
        exit;
    }

    // Sanitize the input fields to prevent SQL injection
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    // Prepare the SQL query to select the user
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);

    // Execute the SQL query
    $stmt->execute();
    $result = $stmt->get_result();

    // Check if the user exists
    if ($result->num_rows == 1) {
        // Get the user data
        $user = $result->fetch_assoc();

        // Verify the password
        if (password_verify($password, $user['password'])) {
            // If the password is correct, log the user in
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];

            // Return a JSON response indicating success
            echo json_encode(array('status' => 'success', 'message' => 'User logged in successfully'));
        } else {
            // If the password is incorrect, return a JSON response indicating failure
            echo json_encode(array('status' => 'failure', 'message' => 'Invalid password'));
        }
    } else {
        // If the user does not exist, return a JSON response indicating failure
        echo json_encode(array('status' => 'failure', 'message' => 'Invalid username'));
    }

    // Close the prepared statement
    $stmt->close();
}

// Handle the register action
if (isset($_POST['action']) && $_POST['action'] == 'register') {
    // Check if the required fields are set
    if (!isset($_POST['username']) || !isset($_POST['email']) || !isset($_POST['password']) || !isset($_POST['confirm_password'])) {
        // If the required fields are not set, return a JSON response indicating failure
        echo json_encode(array('status' => 'failure', 'message' => 'Username, email, password, and confirm password are required'));
        exit;
    }

    // Sanitize the input fields to prevent SQL injection
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);

    // Check if the password and confirm password match
    if ($password != $confirm_password) {
        // If the passwords do not match, return a JSON response indicating failure
        echo json_encode(array('status' => 'failure', 'message' => 'Passwords do not match'));
        exit;
    }

    // Hash the password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Prepare the SQL query to insert the user
    $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $username, $email, $hashed_password);

    // Execute the SQL query
    $stmt->execute();

    // Check if the user was inserted successfully
    if ($stmt->affected_rows == 1) {
        // Return a JSON response indicating success
        echo json_encode(array('status' => 'success', 'message' => 'User registered successfully'));
    } else {
        // If the user was not inserted successfully, return a JSON response indicating failure
        echo json_encode(array('status' => 'failure', 'message' => 'Failed to register user'));
    }

    // Close the prepared statement
    $stmt->close();
}

// Handle the logout action
if (isset($_POST['action']) && $_POST['action'] == 'logout') {
    // Destroy the session to log the user out
    session_destroy();

    // Return a JSON response indicating success
    echo json_encode(array('status' => 'success', 'message' => 'User logged out successfully'));
}

// Handle the check session status action
if (isset($_GET['action']) && $_GET['action'] == 'check_session') {
    // Check if the user is logged in
    if (isset($_SESSION['user_id'])) {
        // If the user is logged in, return a JSON response indicating success
        echo json_encode(array('status' => 'success', 'message' => 'User is logged in'));
    } else {
        // If the user is not logged in, return a JSON response indicating failure
        echo json_encode(array('status' => 'failure', 'message' => 'User is not logged in'));
    }
}