<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    header('HTTP/1.1 401 Unauthorized');
    echo json_encode(array('error' => 'Unauthorized access'));
    exit;
}

// Check if user is admin
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] != 'admin') {
    if (in_array($_SERVER['REQUEST_METHOD'], array('PUT', 'DELETE'))) {
        header('HTTP/1.1 403 Forbidden');
        echo json_encode(array('error' => 'Forbidden access'));
        exit;
    }
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    try {
        // Prepare SQL query
        $stmt = $pdo->prepare('SELECT * FROM asatidha');
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Output data
        header('HTTP/1.1 200 OK');
        header('Content-Type: application/json');
        echo json_encode($data);
    } catch (PDOException $e) {
        // Output error
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('error' => $e->getMessage()));
    }
}

// Handle POST request
elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        // Validate input data
        if (!isset($input['name']) || !isset($input['email']) || !isset($input['phone'])) {
            header('HTTP/1.1 400 Bad Request');
            echo json_encode(array('error' => 'Invalid request data'));
            exit;
        }
        
        // Sanitize input data
        $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
        $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
        $phone = filter_var($input['phone'], FILTER_SANITIZE_NUMBER_INT);
        
        // Prepare SQL query
        $stmt = $pdo->prepare('INSERT INTO asatidha (name, email, phone) VALUES (:name, :email, :phone)');
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->execute();
        
        // Output data
        header('HTTP/1.1 201 Created');
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Teacher created successfully'));
    } catch (PDOException $e) {
        // Output error
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('error' => $e->getMessage()));
    }
}

// Handle PUT request
elseif ($_SERVER['REQUEST_METHOD'] == 'PUT') {
    try {
        // Validate input data
        if (!isset($input['id']) || !isset($input['name']) || !isset($input['email']) || !isset($input['phone'])) {
            header('HTTP/1.1 400 Bad Request');
            echo json_encode(array('error' => 'Invalid request data'));
            exit;
        }
        
        // Sanitize input data
        $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);
        $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
        $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
        $phone = filter_var($input['phone'], FILTER_SANITIZE_NUMBER_INT);
        
        // Prepare SQL query
        $stmt = $pdo->prepare('UPDATE asatidha SET name = :name, email = :email, phone = :phone WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':phone', $phone);
        $stmt->execute();
        
        // Output data
        header('HTTP/1.1 200 OK');
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Teacher updated successfully'));
    } catch (PDOException $e) {
        // Output error
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('error' => $e->getMessage()));
    }
}

// Handle DELETE request
elseif ($_SERVER['REQUEST_METHOD'] == 'DELETE') {
    try {
        // Validate input data
        if (!isset($input['id'])) {
            header('HTTP/1.1 400 Bad Request');
            echo json_encode(array('error' => 'Invalid request data'));
            exit;
        }
        
        // Sanitize input data
        $id = filter_var($input['id'], FILTER_SANITIZE_NUMBER_INT);
        
        // Prepare SQL query
        $stmt = $pdo->prepare('DELETE FROM asatidha WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        
        // Output data
        header('HTTP/1.1 200 OK');
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Teacher deleted successfully'));
    } catch (PDOException $e) {
        // Output error
        header('HTTP/1.1 500 Internal Server Error');
        echo json_encode(array('error' => $e->getMessage()));
    }
}