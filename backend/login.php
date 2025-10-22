<?php 
session_set_cookie_params([
    'path' => '/',              
    'domain' => 'localhost',  
    'secure' => false, 
    'httponly' => true,          
    'samesite' => 'Lax',         
]);
session_start();
include 'db.php'; 
$allowedOrigin = $_SERVER['HTTP_ORIGIN']; 
header("Access-Control-Allow-Origin: $allowedOrigin");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header("Access-Control-Allow-Credentials: true");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
$rawData = file_get_contents("php://input");
$data = json_decode($rawData, true);
if (!$data) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON format']);
    exit();
}
if (empty($data['email']) || empty($data['password'])) {
    echo json_encode(['status' => 'error', 'message' => 'Tous les champs sont requis.']);
    exit();  
}
$email = filter_var($data['email'], FILTER_SANITIZE_EMAIL);
$password = $data['password'];
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'Format d\'email invalide']);
    exit();
}
$sql = "SELECT * FROM clients WHERE email = :email";
$stmt = $pdo->prepare($sql);
$stmt->bindParam(':email', $email);
$stmt->execute();

if ($stmt->rowCount() > 0) {
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if (password_verify($password, $user['password'])) {
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['user_type'] = $user['user_type'];

        echo json_encode([
            'status' => 'success', 
            'message' => 'Connexion réussie',
            'username' => $_SESSION['username'],
            'user_type' => $_SESSION['user_type']
        ]);
     
       
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Mot de passe invalide']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Aucun compte trouvé avec cet email.']);
}
// var_dump($_SESSION);