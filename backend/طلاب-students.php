<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['user_role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Define routes
$routes = array(
    'GET' => array('/students', '/students/:id'),
    'POST' => '/students',
    'PUT' => '/students/:id',
    'DELETE' => '/students/:id'
);

// Process request
$method = $_SERVER['REQUEST_METHOD'];
$route = $_SERVER['REQUEST_URI'];

// Validate route
if (!in_array($method, array('GET', 'POST', 'PUT', 'DELETE'))) {
    http_response_code(405);
    echo json_encode(array('error' => 'Method Not Allowed'));
    exit;
}

// Validate route parameters
if (strpos($route, ':id') !== false) {
    $id = (int)explode('/', $route)[count(explode('/', $route)) - 1];
} else {
    $id = null;
}

// Validate user role
if ($method === 'GET' || $method === 'POST') {
    // No role check needed for GET and POST
} elseif ($method === 'PUT' || $method === 'DELETE') {
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }
}

// Process request
switch ($method) {
    case 'GET':
        if ($id) {
            // Get student by ID
            $stmt = $pdo->prepare('SELECT * FROM students WHERE id = :id');
            $stmt->bindParam(':id', $id);
            $stmt->execute();
            $student = $stmt->fetch();
            if ($student) {
                http_response_code(200);
                header('Content-Type: application/json');
                echo json_encode($student);
            } else {
                http_response_code(404);
                echo json_encode(array('error' => 'Not Found'));
            }
        } else {
            // Get all students
            $stmt = $pdo->prepare('SELECT * FROM students');
            $stmt->execute();
            $students = $stmt->fetchAll();
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($students);
        }
        break;
    case 'POST':
        // Validate input data
        if (!isset($input['name']) || !isset($input['email']) || !isset($input['grade'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Bad Request'));
            exit;
        }
        
        // Sanitize input data
        $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
        $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
        $grade = filter_var($input['grade'], FILTER_SANITIZE_NUMBER_INT);
        
        // Insert new student
        $stmt = $pdo->prepare('INSERT INTO students (name, email, grade) VALUES (:name, :email, :grade)');
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':grade', $grade);
        $stmt->execute();
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Student created successfully'));
        break;
    case 'PUT':
        // Validate input data
        if (!isset($input['name']) || !isset($input['email']) || !isset($input['grade'])) {
            http_response_code(400);
            echo json_encode(array('error' => 'Bad Request'));
            exit;
        }
        
        // Sanitize input data
        $name = filter_var($input['name'], FILTER_SANITIZE_STRING);
        $email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
        $grade = filter_var($input['grade'], FILTER_SANITIZE_NUMBER_INT);
        
        // Update student
        $stmt = $pdo->prepare('UPDATE students SET name = :name, email = :email, grade = :grade WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':grade', $grade);
        $stmt->execute();
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Student updated successfully'));
        break;
    case 'DELETE':
        // Delete student
        $stmt = $pdo->prepare('DELETE FROM students WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Student deleted successfully'));
        break;
}