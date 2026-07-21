<?php
require_once 'db.php';

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

// Check if the user is logged in
if (!isset($_SESSION['logged_in']) || !$_SESSION['logged_in']) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Check if the user is an admin
if ($method === 'PUT' || $method === 'DELETE') {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
}

// Get the request body
$body = json_decode(file_get_contents('php://input'), true);

// Handle GET requests
if ($method === 'GET') {
    // Validate the request parameters
    if (!isset($body['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize the request parameters
    $id = intval($body['id']);

    // Prepare the SQL query
    $stmt = $pdo->prepare('SELECT * FROM lessons WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Fetch the result
    $result = $stmt->fetch();

    // Output the result
    if ($result) {
        http_response_code(200);
        echo json_encode($result);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Not found'));
    }
}

// Handle POST requests
if ($method === 'POST') {
    // Validate the request parameters
    if (!isset($body['title']) || !isset($body['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize the request parameters
    $title = trim($body['title']);
    $description = trim($body['description']);

    // Prepare the SQL query
    $stmt = $pdo->prepare('INSERT INTO lessons (title, description) VALUES (:title, :description)');
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // Output the result
    http_response_code(201);
    echo json_encode(array('message' => 'Created successfully'));
}

// Handle PUT requests
if ($method === 'PUT') {
    // Validate the request parameters
    if (!isset($body['id']) || !isset($body['title']) || !isset($body['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize the request parameters
    $id = intval($body['id']);
    $title = trim($body['title']);
    $description = trim($body['description']);

    // Prepare the SQL query
    $stmt = $pdo->prepare('UPDATE lessons SET title = :title, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // Output the result
    http_response_code(200);
    echo json_encode(array('message' => 'Updated successfully'));
}

// Handle DELETE requests
if ($method === 'DELETE') {
    // Validate the request parameters
    if (!isset($body['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize the request parameters
    $id = intval($body['id']);

    // Prepare the SQL query
    $stmt = $pdo->prepare('DELETE FROM lessons WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Output the result
    http_response_code(204);
    echo json_encode(array('message' => 'Deleted successfully'));
}
?>