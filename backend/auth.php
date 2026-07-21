<?php
// Start the session to handle user authentication
session_start();

// Import the database connection script
require_once 'db.php';

// Define a function to check user session status
function check_session_status() {
    // Check if the user is logged in
    if (isset($_SESSION['user_id'])) {
        return true;
    } else {
        return false;
    }
}

// Define a function to handle user registration
function register_user() {
    // Check if the form has been submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Check if the form has all required fields
        if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
            // Sanitize user input
            $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
            $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
            $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

            // Check if the username and email are unique
            $query = $db->prepare("SELECT * FROM users WHERE username = :username OR email = :email");
            $query->bindParam(':username', $username);
            $query->bindParam(':email', $email);
            $query->execute();
            $result = $query->fetch();

            // Check if the user already exists
            if ($result) {
                // Return an error message if the user already exists
                return json_encode(array('error' => 'Username or email already exists'));
            } else {
                // Hash the password
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Insert the user into the database
                $query = $db->prepare("INSERT INTO users (username, email, password) VALUES (:username, :email, :password)");
                $query->bindParam(':username', $username);
                $query->bindParam(':email', $email);
                $query->bindParam(':password', $hashed_password);
                $query->execute();

                // Return a success message
                return json_encode(array('success' => 'User registered successfully'));
            }
        } else {
            // Return an error message if the form is missing required fields
            return json_encode(array('error' => 'Missing required fields'));
        }
    } else {
        // Return an error message if the form has not been submitted
        return json_encode(array('error' => 'Invalid request'));
    }
}

// Define a function to handle user login
function login_user() {
    // Check if the form has been submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Check if the form has all required fields
        if (isset($_POST['username']) && isset($_POST['password'])) {
            // Sanitize user input
            $username = filter_var($_POST['username'], FILTER_SANITIZE_STRING);
            $password = filter_var($_POST['password'], FILTER_SANITIZE_STRING);

            // Check if the username and password are valid
            $query = $db->prepare("SELECT * FROM users WHERE username = :username");
            $query->bindParam(':username', $username);
            $query->execute();
            $result = $query->fetch();

            // Check if the user exists
            if ($result) {
                // Verify the password
                if (password_verify($password, $result['password'])) {
                    // Log the user in
                    $_SESSION['user_id'] = $result['id'];
                    return json_encode(array('success' => 'User logged in successfully'));
                } else {
                    // Return an error message if the password is incorrect
                    return json_encode(array('error' => 'Incorrect password'));
                }
            } else {
                // Return an error message if the username is incorrect
                return json_encode(array('error' => 'Incorrect username'));
            }
        } else {
            // Return an error message if the form is missing required fields
            return json_encode(array('error' => 'Missing required fields'));
        }
    } else {
        // Return an error message if the form has not been submitted
        return json_encode(array('error' => 'Invalid request'));
    }
}

// Define a function to handle user logout
function logout_user() {
    // Destroy the session
    session_destroy();
    return json_encode(array('success' => 'User logged out successfully'));
}

// Handle AJAX requests
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest') {
    // Check if the request is a GET request
    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        // Check the session status
        echo json_encode(array('session_status' => check_session_status()));
    } elseif ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Check the action
        if (isset($_POST['action'])) {
            // Handle the action
            switch ($_POST['action']) {
                case 'register':
                    echo register_user();
                    break;
                case 'login':
                    echo login_user();
                    break;
                case 'logout':
                    echo logout_user();
                    break;
            }
        } else {
            // Return an error message if the action is missing
            echo json_encode(array('error' => 'Missing action'));
        }
    } else {
        // Return an error message if the request method is invalid
        echo json_encode(array('error' => 'Invalid request method'));
    }
} else {
    // Return an error message if the request is not an AJAX request
    echo json_encode(array('error' => 'Invalid request'));
}