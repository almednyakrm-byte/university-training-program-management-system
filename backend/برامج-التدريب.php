<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get user role
$userRole = $_SESSION['role'];

// Check if user is admin
$isAdmin = ($userRole == 'admin');

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Validate input data
if (!isset($inputData['id']) && !isset($inputData['name']) && !isset($inputData['description'])) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid input data'));
    exit;
}

// Sanitize input data
$inputData['name'] = trim($inputData['name']);
$inputData['description'] = trim($inputData['description']);

// Connect to database
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    // Check if user is admin or logged in
    if ($isAdmin || $_SESSION['logged_in']) {
        // Get all programs
        $stmt = $db->prepare('SELECT * FROM برامج_التدريب');
        $stmt->execute();
        $programs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        echo json_encode($programs);
    } else {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Check if user is admin or logged in
    if ($isAdmin || $_SESSION['logged_in']) {
        // Insert new program
        $stmt = $db->prepare('INSERT INTO برامج_التدريب (name, description) VALUES (:name, :description)');
        $stmt->bindParam(':name', $inputData['name']);
        $stmt->bindParam(':description', $inputData['description']);
        $stmt->execute();
        http_response_code(201);
        echo json_encode(array('message' => 'Program created successfully'));
    } else {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    // Check if user is admin
    if ($isAdmin) {
        // Update existing program
        $stmt = $db->prepare('UPDATE برامج_التدريب SET name = :name, description = :description WHERE id = :id');
        $stmt->bindParam(':id', $inputData['id']);
        $stmt->bindParam(':name', $inputData['name']);
        $stmt->bindParam(':description', $inputData['description']);
        $stmt->execute();
        http_response_code(200);
        echo json_encode(array('message' => 'Program updated successfully'));
    } else {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    // Check if user is admin
    if ($isAdmin) {
        // Delete existing program
        $stmt = $db->prepare('DELETE FROM برامج_التدريب WHERE id = :id');
        $stmt->bindParam(':id', $inputData['id']);
        $stmt->execute();
        http_response_code(200);
        echo json_encode(array('message' => 'Program deleted successfully'));
    } else {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
    }
}

// Close database connection
$db = null;