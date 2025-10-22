<?php
include 'db.php';
$allowedOrigin = $_SERVER['HTTP_ORIGIN']; 
header("Access-Control-Allow-Origin: $allowedOrigin");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Credentials: true");
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') 
{
    http_response_code(200);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $username = isset($data['username']) ? trim($data['username']) : null;
    $email = isset($data['email']) ? trim($data['email']) : null;
    $password = isset($data['password']) ? $data['password'] : null;
    $confirmPassword = isset($data['confirmPassword']) ? $data['confirmPassword'] : null;
 
  
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(["success" => false, "message" => "Adresse e-mail invalide."]);
        exit;
    }
    if ($password !== $confirmPassword) {
        echo json_encode(["success" => false, "message" => "Les mots de passe ne correspondent pas."]);
        exit;
    }
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $sql = "INSERT INTO clients (username, email, password) VALUES (:username, :email, :password)";
    $stmt = $pdo->prepare($sql);
    try {
        $stmt->execute(['username' => $username, 'email' => $email, 'password' => $hashedPassword]);
        echo json_encode(["success" => true, "message" => "Inscription réussie !"]);
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') { 
            echo json_encode(["success" => false, "message" => "L'e-mail est déjà utilisé."]);
        } else {
            echo json_encode(["success" => false, "message" => "Erreur : " . $e->getMessage()]);
        }
    }
} else {
    http_response_code(405);
    echo json_encode(["success" => false, "message" => "Méthode non autorisée."]);
}
?>
