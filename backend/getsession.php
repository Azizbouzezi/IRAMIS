<?php
session_set_cookie_params([
    'path' => '/',         
    'domain' => 'localhost',
    'secure' => false,    
    'httponly' => true,   
    'samesite' => 'Lax', 
]);
session_start();
// error_log("Session ID in getsession.php: " . session_id());
// error_log("Session data: " . print_r($_SESSION, true));

$allowedOrigin = $_SERVER['HTTP_ORIGIN']; 
header("Access-Control-Allow-Origin: $allowedOrigin");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if (isset($_SESSION['username']) && isset($_SESSION['email'])) {
    echo json_encode([
        'status' => 'success',
        'username' => $_SESSION['username'],
        'email' => $_SESSION['email'],
        'user_type'=> trim($_SESSION['user_type']),
    ]);
} else {
    echo json_encode(['status' => 'error', 'message' => 'No active session found']);
}
?>
