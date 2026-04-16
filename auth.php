<?php

require_once __DIR__ . '/helpers.php';

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$response = ['success' => false, 'message' => 'Invalid request'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    switch ($action) {
        case 'login':
            $email    = htmlspecialchars(trim($_POST['email'] ?? ''));
            $password = $_POST['password'] ?? '';
            
            if (empty($email) || empty($password)) {
                $response = ['success' => false, 'message' => 'All fields are required'];
                break;
            }
            
            $result = validateLogin($email, $password);
            if ($result['success']) {
                $_SESSION['user_id']    = $result['user']['id'];
                $_SESSION['user_name']  = $result['user']['name'];
                $_SESSION['user_email'] = $result['user']['email'];
                session_regenerate_id(true);
                $response = ['success' => true, 'message' => 'Login successful'];
            } else {
                $response = $result;
            }
            break;
            
        case 'register':
            $name     = htmlspecialchars(trim($_POST['name'] ?? ''));
            $email    = htmlspecialchars(trim($_POST['email'] ?? ''));
            $password = $_POST['password'] ?? '';
            $confirm  = $_POST['confirm_password'] ?? '';
            
            if (empty($name) || empty($email) || empty($password)) {
                $response = ['success' => false, 'message' => 'All fields are required'];
                break;
            }
            if (strlen($password) < 6) {
                $response = ['success' => false, 'message' => 'Password must be at least 6 characters'];
                break;
            }
            if ($password !== $confirm) {
                $response = ['success' => false, 'message' => 'Passwords do not match'];
                break;
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $response = ['success' => false, 'message' => 'Invalid email format'];
                break;
            }
            
            $result = createUser($name, $email, $password);
            if ($result['success']) {
                $_SESSION['user_id']    = $result['user']['id'];
                $_SESSION['user_name']  = $result['user']['name'];
                $_SESSION['user_email'] = $result['user']['email'];
                session_regenerate_id(true);
                $response = ['success' => true, 'message' => 'Account created successfully'];
            } else {
                $response = $result;
            }
            break;
    }
}

// If AJAX request, return JSON
if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    header('Content-Type: application/json');
    echo json_encode($response);
    exit;
}

// Otherwise redirect
if ($response['success']) {
    header('Location: ../dashboard.php');
} else {
    $redirectPage = ($action === 'register') ? 'register' : 'login';
    header('Location: ../' . $redirectPage . '.php?error=' . urlencode($response['message']));
}
exit;
?>
