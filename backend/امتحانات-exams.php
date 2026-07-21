<?php

require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Get input data from JSON or POST
$inputData = json_decode(file_get_contents('php://input'), true);
if (empty($inputData)) {
    $inputData = $_POST;
}

// Define routes for CRUD operations
$routes = [
    '/exams' => [
        'GET' => function() use ($db) {
            // Select all exams
            $stmt = $db->prepare('SELECT * FROM exams');
            $stmt->execute();
            $exams = $stmt->fetchAll(PDO::FETCH_ASSOC);
            // Return exams as JSON
            header('Content-Type: application/json');
            echo json_encode($exams);
            http_response_code(200);
        },
        'POST' => function() use ($db, $inputData) {
            // Validate input data
            $requiredFields = ['examName', 'examDate'];
            foreach ($requiredFields as $field) {
                if (!isset($inputData[$field]) || empty($inputData[$field])) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Missing required field: ' . $field]);
                    return;
                }
            }
            // Sanitize input data
            $inputData['examName'] = htmlspecialchars($inputData['examName']);
            $inputData['examDate'] = htmlspecialchars($inputData['examDate']);
            // Insert new exam
            $stmt = $db->prepare('INSERT INTO exams (examName, examDate) VALUES (:examName, :examDate)');
            $stmt->execute($inputData);
            // Return new exam as JSON
            $newExam = $db->lastInsertId();
            $stmt = $db->prepare('SELECT * FROM exams WHERE id = :id');
            $stmt->execute(['id' => $newExam]);
            $newExam = $stmt->fetch(PDO::FETCH_ASSOC);
            header('Content-Type: application/json');
            echo json_encode($newExam);
            http_response_code(201);
        }
    ],
    '/exams/:id' => [
        'GET' => function($id) use ($db) {
            // Select exam by ID
            $stmt = $db->prepare('SELECT * FROM exams WHERE id = :id');
            $stmt->execute(['id' => $id]);
            $exam = $stmt->fetch(PDO::FETCH_ASSOC);
            // Return exam as JSON
            if ($exam) {
                header('Content-Type: application/json');
                echo json_encode($exam);
                http_response_code(200);
            } else {
                http_response_code(404);
                echo json_encode(['error' => 'Exam not found']);
            }
        },
        'PUT' => function($id) use ($db, $inputData, $userRole, $userID) {
            // Validate input data
            $requiredFields = ['examName', 'examDate'];
            foreach ($requiredFields as $field) {
                if (!isset($inputData[$field]) || empty($inputData[$field])) {
                    http_response_code(400);
                    echo json_encode(['error' => 'Missing required field: ' . $field]);
                    return;
                }
            }
            // Sanitize input data
            $inputData['examName'] = htmlspecialchars($inputData['examName']);
            $inputData['examDate'] = htmlspecialchars($inputData['examDate']);
            // Check if user is admin
            if ($userRole !== 'admin') {
                http_response_code(403);
                echo json_encode(['error' => 'Only admins can edit exams']);
                return;
            }
            // Update exam
            $stmt = $db->prepare('UPDATE exams SET examName = :examName, examDate = :examDate WHERE id = :id');
            $stmt->execute(array_merge($inputData, ['id' => $id]));
            // Return updated exam as JSON
            $stmt = $db->prepare('SELECT * FROM exams WHERE id = :id');
            $stmt->execute(['id' => $id]);
            $updatedExam = $stmt->fetch(PDO::FETCH_ASSOC);
            header('Content-Type: application/json');
            echo json_encode($updatedExam);
            http_response_code(200);
        },
        'DELETE' => function($id) use ($db, $userRole, $userID) {
            // Check if user is admin
            if ($userRole !== 'admin') {
                http_response_code(403);
                echo json_encode(['error' => 'Only admins can delete exams']);
                return;
            }
            // Delete exam
            $stmt = $db->prepare('DELETE FROM exams WHERE id = :id');
            $stmt->execute(['id' => $id]);
            // Return success message
            http_response_code(204);
            echo json_encode(['message' => 'Exam deleted successfully']);
        }
    ]
];

// Get route and method from URL
$route = explode('/', $_SERVER['REQUEST_URI']);
$route = end($route);
$method = $_SERVER['REQUEST_METHOD'];

// Check if route and method match
if (isset($routes[$route]) && isset($routes[$route][$method])) {
    // Call route function
    $routes[$route][$method]($route === 'exams' ? '' : explode('/', $route)[1]);
} else {
    http_response_code(404);
    echo json_encode(['error' => 'Route not found']);
}


This code defines a RESTful API for managing exams, supporting full CRUD operations. It uses PDO prepared statements to prevent SQL injections and implements user role authorization checks to ensure only admins can edit or delete exams. The code also includes comments to describe validation, sanitization, SQL query structure, and output processing.