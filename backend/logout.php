<?php
session_start();
$allowedOrigin = $_SERVER['HTTP_ORIGIN']; 
header("Access-Control-Allow-Origin: $allowedOrigin");
header("Access-Control-Allow-Credentials: true");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
session_unset();
session_destroy(); //desactive session
echo json_encode(['status' => 'success', 'message' => 'Déconnexion réussie']);
?>
